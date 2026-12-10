<?php

namespace Tests\Feature;

use App\Http\Middleware\UserActivity;
use App\MainCms\Middleware\GlobalData;
use App\Models\User;
use App\Services\TwoFactorAuthentication;
use App\Services\UserImpersonation;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use PragmaRX\Google2FA\Google2FA;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class TwoFactorAuthenticationTest extends TestCase
{
    private User $user;
    private Google2FA $totp;
    private TwoFactorAuthentication $twoFactor;
    private const PASSWORD = 'Example-password-123!';

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'two-factor.required' => true, 'cmsConfig.system.maintenance.active' => false,
            'cmsConfig.module.user.auth.login_lock.active' => false,
            'cmsConfig.website.package.recaptcha_activate.login_backend' => false,
            'cmsConfig.website.package.recaptcha_activate.login' => false,
        ]);
        $this->withoutMiddleware([GlobalData::class, UserActivity::class]);
        view()->getFinder()->prependLocation(__DIR__.'/../Fixtures/TwoFactor');
        Schema::create('users', function (Blueprint $table) {
            $table->id(); $table->string('name'); $table->string('email')->unique();
            $table->string('username')->unique(); $table->string('password');
            $table->boolean('active')->default(true); $table->rememberToken();
            $table->timestamps(); $table->softDeletes();
        });
        foreach ([
            '2024_03_08_235533_create_permission_tables.php',
            '2024_03_09_000014_create_user_sessions_table.php',
            '2024_03_09_000050_create_user_login_faileds_table.php',
            '2026_12_03_000002_add_two_factor_authentication_to_users_table.php',
        ] as $migration) {
            (require database_path('migrations/'.$migration))->up();
        }
        Role::create(['name' => 'member', 'guard_name' => 'web']);
        $this->user = User::forceCreate([
            'name' => 'Example member', 'email' => 'member@example.test', 'username' => 'member1',
            'password' => Hash::make(self::PASSWORD), 'active' => true,
        ]);
        $this->user->assignRole('member');
        $this->totp = new Google2FA();
        $this->twoFactor = app(TwoFactorAuthentication::class);
        Route::middleware(['web', 'auth'])->get('/__tests/protected', fn () => response('Protected account data'));
    }

    public function test_profile_displays_two_factor_status_without_exposing_secrets(): void
    {
        [$secret, $codes] = $this->enable();
        $html = view('apps.users.includes.two-factor-status', ['data' => ['user' => $this->user->fresh()]])->render();
        $this->assertStringContainsString('Enabled on', $html);
        $this->assertStringContainsString('Manage security', $html);
        $this->assertStringContainsString(route('two-factor.settings.show'), $html);
        $this->assertStringNotContainsString($secret, $html);
        foreach ($codes as $code) {
            $this->assertStringNotContainsString($code, $html);
            $this->assertStringNotContainsString(hash('sha256', $code), $html);
        }
    }

    public function test_profile_offers_optional_two_factor_setup_for_unenrolled_accounts(): void
    {
        $html = view('apps.users.includes.two-factor-status', ['data' => ['user' => $this->user]])->render();
        $this->assertStringContainsString('Disabled', $html);
        $this->assertStringContainsString('Set up authenticator', $html);
        $this->assertStringNotContainsString('Enabled on', $html);
    }

    private function passwordLogin(): void
    {
        $this->post('/admin/authentication', [
            'username' => 'member1', 'password' => self::PASSWORD, 'remember' => '1',
        ])->assertRedirect(route('two-factor.challenge'));
        $pending = session('two_factor.pending');
        $this->assertNotNull($pending);
        $this->assertGreaterThan(time(), $pending['expires']);
        $this->assertSame(hash('sha256', $this->user->fresh()->password), $pending['password_hash']);
        $this->assertTrue($this->user->fresh()->hasRole(config('cmsConfig.module.user.auth.role_backend')));
        $this->assertGuest();
    }

    private function enable(): array
    {
        $secret = $this->totp->generateSecretKey();
        $codes = $this->twoFactor->newRecoveryCodes();
        $this->user->forceFill([
            'two_factor_secret' => $secret, 'two_factor_confirmed_at' => now()->subDay(),
            'two_factor_last_step' => $this->totp->getTimestamp() - 2,
            'two_factor_recovery_codes' => array_map(fn ($code) => hash('sha256', $code), $codes),
        ])->save();
        return [$secret, $codes];
    }

    public function test_password_alone_never_authenticates_an_unenrolled_user(): void
    {
        $this->passwordLogin();
        $this->get(route('two-factor.challenge'))->assertRedirect(route('two-factor.setup'));
        $this->get('/__tests/protected')->assertRedirect();
        $this->assertGuest();
        $this->assertFalse($this->user->fresh()->hasTwoFactorAuthentication());
    }

    public function test_password_login_rejects_incorrect_password(): void
    {
        $this->post('/admin/authentication', ['username' => 'member1', 'password' => 'incorrect-password'])
            ->assertSessionMissing('two_factor.pending');
        $this->assertGuest();
    }

    public function test_setup_requires_code_confirmation_and_returns_recovery_codes_once(): void
    {
        $this->passwordLogin();
        $response = $this->get(route('two-factor.setup'))->assertOk()->assertHeader('Cache-Control', 'no-store, private');
        $secret = $response->viewData('secret');
        $this->assertFalse($this->user->fresh()->hasTwoFactorAuthentication());
        $this->post(route('two-factor.confirm'), ['code' => $this->totp->getCurrentOtp($secret)])
            ->assertOk()->assertSee('Save your recovery codes')->assertViewHas('codes', fn ($codes) => count($codes) === 8);
        $this->assertAuthenticatedAs($this->user);
        $this->assertTrue($this->user->fresh()->hasTwoFactorAuthentication());
        $this->get('/__tests/protected')->assertOk()->assertSee('Protected account data');
        $this->get(route('two-factor.settings.show'))->assertOk()->assertDontSee('Save your recovery codes');
    }

    public function test_setup_post_cannot_create_a_secret_without_prior_setup(): void
    {
        $this->passwordLogin();
        $this->post(route('two-factor.confirm'), ['code' => '123456'])->assertSessionHasErrors('code');
        $this->assertFalse($this->user->fresh()->hasTwoFactorAuthentication());
        $this->assertGuest();
    }

    public function test_enrolled_user_must_verify_before_access_or_remember_cookie(): void
    {
        [$secret] = $this->enable();
        $this->passwordLogin();
        $this->assertNull($this->user->fresh()->remember_token);
        $this->post(route('two-factor.verify'), ['code' => $this->totp->getCurrentOtp($secret)])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($this->user);
        $this->assertNotNull($this->user->fresh()->remember_token);
        $this->get('/__tests/protected')->assertOk();
    }

    public function test_otp_cannot_be_replayed(): void
    {
        [$secret] = $this->enable();
        $code = $this->totp->getCurrentOtp($secret);
        $this->twoFactor->verify($this->user, $code, null);
        $this->expectException(ValidationException::class);
        $this->twoFactor->verify($this->user->fresh(), $code, null);
    }

    public function test_recovery_code_is_consumed_and_cannot_be_reused(): void
    {
        [, $codes] = $this->enable();
        $this->passwordLogin();
        $this->post(route('two-factor.verify'), ['recovery_code' => $codes[0]])->assertRedirect(route('dashboard'));
        $this->assertCount(7, $this->user->fresh()->two_factor_recovery_codes);
        $this->expectException(ValidationException::class);
        $this->twoFactor->verify($this->user->fresh(), null, $codes[0]);
    }

    public function test_expired_password_challenge_cannot_authenticate(): void
    {
        [$secret] = $this->enable();
        $this->passwordLogin();
        $this->withSession(['two_factor.pending.expires' => time()-1]);
        $this->post(route('two-factor.verify'), ['code' => $this->totp->getCurrentOtp($secret)])->assertRedirect();
        $this->assertGuest();
    }

    public function test_account_password_change_invalidates_pending_challenge(): void
    {
        [$secret] = $this->enable();
        $this->passwordLogin();
        $this->user->forceFill(['password' => Hash::make('Changed-password-123!')])->save();
        $this->post(route('two-factor.verify'), ['code' => $this->totp->getCurrentOtp($secret)])->assertRedirect();
        $this->assertGuest();
    }

    public function test_deactivated_account_cannot_complete_pending_challenge(): void
    {
        [$secret] = $this->enable();
        $this->passwordLogin();
        $this->user->forceFill(['active' => false])->save();
        $this->post(route('two-factor.verify'), ['code' => $this->totp->getCurrentOtp($secret)])->assertRedirect();
        $this->assertGuest();
    }

    public function test_existing_unenrolled_session_is_restricted_to_setup(): void
    {
        $this->actingAs($this->user)->get('/__tests/protected')->assertRedirect(route('two-factor.settings.show'));
        $this->get(route('two-factor.settings.show'))->assertOk()->assertSee('Setup required');
        $this->post(route('two-factor.settings.start'), ['current_password' => 'wrong'])->assertSessionHasErrors('current_password');
    }

    public function test_existing_or_remembered_session_cannot_bypass_two_factor_verification(): void
    {
        $this->enable();
        $this->actingAs($this->user)->get('/__tests/protected')->assertRedirect();
        $this->assertGuest();
    }

    public function test_session_marker_is_bound_to_the_current_user_and_password(): void
    {
        $this->enable();
        $marker = $this->twoFactor->marker($this->user);
        $this->actingAs($this->user)->withSession(['two_factor.verified' => $marker])->get('/__tests/protected')->assertOk();
        $this->user->forceFill(['password' => Hash::make('Changed-password-123!')])->save();
        Auth::setUser($this->user->fresh());
        $this->get('/__tests/protected')->assertRedirect();
        $this->assertGuest();
    }

    public function test_verified_staff_can_view_a_lower_account_and_return_without_sharing_its_two_factor_session(): void
    {
        $this->enable();
        Schema::table('roles', fn (Blueprint $table) => $table->unsignedInteger('level')->default(10));
        $permission = Permission::create(['name' => 'users']);

        foreach (['webdev' => 1, 'super' => 2, 'admin' => 4] as $name => $level) {
            $role = Role::create(['name' => $name]);
            $role->forceFill(['level' => $level])->save();
            $role->givePermissionTo($permission);
            $actor = User::forceCreate([
                'name' => $name, 'email' => $name.'@example.test', 'username' => $name,
                'password' => Hash::make(self::PASSWORD), 'active' => true,
                'two_factor_secret' => $this->totp->generateSecretKey(), 'two_factor_confirmed_at' => now(),
            ])->assignRole($role);
            $marker = $this->twoFactor->marker($actor);

            $this->actingAs($actor)->withSession(['two_factor.verified' => $marker]);
            $this->put(route('user.bypass', $this->user->id))->assertRedirect(route('dashboard'))
                ->assertSessionMissing('two_factor.verified')->assertSessionHas(UserImpersonation::SESSION_KEY.'.actor_id', $actor->id);
            $this->assertAuthenticatedAs($this->user);
            $this->get('/__tests/protected')->assertOk()->assertHeader('Cache-Control', 'no-store, private');
            $this->get(route('two-factor.settings.show'))->assertForbidden();
            $this->post(route('member.elections.vote', 1), ['candidate_id' => 1])->assertForbidden();
            $this->put(route('user.bypass', $actor->id))->assertForbidden();
            $this->post(route('user.bypass.stop'))->assertRedirect(route('user.list'))
                ->assertSessionHas('two_factor.verified', $marker)->assertSessionMissing(UserImpersonation::SESSION_KEY);
            $this->assertAuthenticatedAs($actor);
        }
    }

    public function test_committee_signs_in_to_elections_with_or_without_enrolled_two_factor(): void
    {
        config(['two-factor.required' => false, 'cmsConfig.module.user.auth.role_backend' => ['admin']]);
        $role = Role::create(['name' => 'committee']);
        $role->givePermissionTo(Permission::create(['name' => 'elections']));
        $this->user->syncRoles([$role]);
        $credentials = ['username' => $this->user->username, 'password' => self::PASSWORD];

        $this->post('/admin/authentication', $credentials)->assertRedirect(route('feature.elections'));
        $this->assertAuthenticatedAs($this->user);
        Auth::logout();

        [$secret] = $this->enable();
        $this->post('/admin/authentication', $credentials)->assertRedirect(route('two-factor.challenge'));
        $this->post(route('two-factor.verify'), ['code' => $this->totp->getCurrentOtp($secret)])
            ->assertRedirect(route('feature.elections'));
        $this->assertAuthenticatedAs($this->user);
    }

    public function test_webdev_can_set_up_two_factor_and_use_login_as(): void
    {
        config(['two-factor.required' => false]);
        Schema::table('roles', fn (Blueprint $table) => $table->unsignedInteger('level')->default(10));
        $role = Role::create(['name' => 'webdev']);
        $role->forceFill(['level' => 1])->save();
        $role->givePermissionTo(Permission::create(['name' => 'users']));
        $actor = User::forceCreate([
            'name' => 'Webdev', 'email' => 'webdev@example.test', 'username' => 'webdev',
            'password' => Hash::make(self::PASSWORD), 'active' => true,
        ])->assignRole($role);

        $notice = 'apps.users.includes.login-as-setup';
        $this->actingAs($this->user);
        $this->assertStringNotContainsString('Login as', view($notice)->render());

        $this->actingAs($actor)->get('/__tests/protected')->assertOk();
        $this->assertStringContainsString(route('two-factor.settings.show'), view($notice)->render());
        $this->put(route('user.bypass', $this->user->id))->assertForbidden();

        $this->post(route('two-factor.settings.start'), ['current_password' => self::PASSWORD])
            ->assertRedirect(route('two-factor.settings.setup'));
        $secret = $this->get(route('two-factor.settings.setup'))->assertOk()->viewData('secret');
        $this->post(route('two-factor.settings.confirm'), ['code' => $this->totp->getCurrentOtp($secret)])
            ->assertOk();

        $this->assertStringNotContainsString('Login as', view($notice)->render());
        $this->put(route('user.bypass', $this->user->id))->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($this->user);
    }

    public function test_login_as_rejects_unverified_staff_and_targets_at_the_same_or_higher_level(): void
    {
        $this->enable();
        Schema::table('roles', fn (Blueprint $table) => $table->unsignedInteger('level')->default(10));
        $admin = Role::create(['name' => 'admin']);
        $admin->forceFill(['level' => 4])->save();
        $admin->givePermissionTo(Permission::create(['name' => 'users']));
        $actor = User::forceCreate([
            'name' => 'Admin', 'email' => 'admin@example.test', 'username' => 'admin',
            'password' => Hash::make(self::PASSWORD), 'active' => true,
            'two_factor_secret' => $this->totp->generateSecretKey(), 'two_factor_confirmed_at' => now(),
        ])->assignRole($admin);

        $this->actingAs($actor)->putJson(route('user.bypass', $this->user->id))->assertUnauthorized();
        $this->assertGuest();

        $this->actingAs($actor)->withSession(['two_factor.verified' => $this->twoFactor->marker($actor)]);
        $this->user->assignRole($admin);
        $this->put(route('user.bypass', $this->user->id))->assertForbidden();
        $super = Role::create(['name' => 'super']);
        $super->forceFill(['level' => 2])->save();
        $this->user->assignRole($super);
        $this->put(route('user.bypass', $this->user->id))->assertForbidden();
        $this->assertAuthenticatedAs($actor);
    }

    public function test_secrets_are_encrypted_and_not_in_user_serialization(): void
    {
        [$secret, $codes] = $this->enable();
        $stored = DB::table('users')->where('id', $this->user->id)->first();
        $this->assertNotSame($secret, $stored->two_factor_secret);
        $this->assertSame($secret, Crypt::decryptString($stored->two_factor_secret));
        $this->assertStringNotContainsString($codes[0], $stored->two_factor_recovery_codes);
        $serialized = $this->user->makeHidden(['avatar_src', 'is_online'])->toArray();
        $this->assertArrayNotHasKey('two_factor_secret', $serialized);
        $this->assertArrayNotHasKey('two_factor_recovery_codes', $serialized);
    }

    public function test_account_attempt_limit_survives_new_password_challenges(): void
    {
        $this->enable();
        for ($attempt = 0; $attempt < 5; $attempt++) {
            try { $this->twoFactor->verify($this->user, 'invalid', null); } catch (ValidationException $exception) {}
        }
        $this->passwordLogin();
        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('Too many attempts');
        $this->twoFactor->verify($this->user, null, 'invalid');
    }

    public function test_verified_user_can_regenerate_recovery_codes_with_password_and_fresh_code(): void
    {
        [$secret, $oldCodes] = $this->enable();
        $this->actingAs($this->user)->withSession(['two_factor.verified' => $this->twoFactor->marker($this->user)]);
        $response = $this->post(route('two-factor.settings.recovery'), [
            'current_password' => self::PASSWORD, 'code' => $this->totp->getCurrentOtp($secret),
        ])->assertOk()->assertViewHas('codes', fn ($codes) => count($codes) === 8);
        $this->assertNotSame($oldCodes, $response->viewData('codes'));
        $this->expectException(ValidationException::class);
        $this->twoFactor->verify($this->user->fresh(), null, $oldCodes[0]);
    }

    public function test_verified_user_can_disable_optional_two_factor_with_password_and_code(): void
    {
        config(['two-factor.required' => false]);
        [$secret] = $this->enable();
        $this->actingAs($this->user)->withSession(['two_factor.verified' => $this->twoFactor->marker($this->user)]);
        $this->get(route('two-factor.settings.show'))->assertOk()->assertSee('Disable two-factor authentication');

        $disable = route('two-factor.settings.disable');
        $code = $this->totp->getCurrentOtp($secret);
        $this->post($disable, ['current_password' => 'wrong', 'code' => $code])
            ->assertSessionHasErrorsIn('disableTwoFactor', 'current_password');
        $this->assertTrue($this->user->fresh()->hasTwoFactorAuthentication());

        $this->post($disable, ['current_password' => self::PASSWORD, 'code' => $code])
            ->assertRedirect(route('user.profile'))->assertSessionMissing('two_factor');
        $user = $this->user->fresh();
        $this->assertNull($user->two_factor_secret);
        $this->assertNull($user->two_factor_recovery_codes);
        $this->assertNull($user->two_factor_confirmed_at);
        $this->assertNull($user->two_factor_last_step);

        Auth::logout();
        $this->post(route('login'), ['username' => $user->username, 'password' => self::PASSWORD])
            ->assertRedirect(route('dashboard'))->assertSessionMissing('two_factor.pending');
        $this->assertAuthenticatedAs($user);
    }

    public function test_existing_account_can_enroll_only_after_password_confirmation(): void
    {
        config(['two-factor.required' => false]);
        $this->actingAs($this->user);
        $this->post(route('two-factor.settings.start'), ['current_password' => self::PASSWORD])
            ->assertRedirect(route('two-factor.settings.setup'));
        $response = $this->get(route('two-factor.settings.setup'))->assertOk()->assertViewHas('secret');
        $secret = $response->viewData('secret');
        $this->get('/__tests/protected')->assertOk();
        $this->post(route('two-factor.settings.confirm'), ['code' => $this->totp->getCurrentOtp($secret)])
            ->assertOk()->assertSee('Save your recovery codes')->assertViewHas('target', route('user.profile'));
        $this->get('/__tests/protected')->assertOk();
    }

    public function test_forgot_password_link_resets_password_and_preserves_two_factor(): void
    {
        config([
            'two-factor.required' => false,
            'cmsConfig.module.user.auth.forgot_password' => true,
            'cmsConfig.website.package.recaptcha_activate.forgot_password' => false,
        ]);
        (require database_path('migrations/2014_10_12_100000_create_password_reset_tokens_table.php'))->up();
        Notification::fake();
        [$secret] = $this->enable();

        $this->get(route('password.email'))->assertOk();
        $this->from(route('password.email'))->post(route('password.email'), ['email' => $this->user->email])
            ->assertRedirect(route('password.email'))->assertSessionHas('status');
        $notification = Notification::sent($this->user, ResetPassword::class)->sole();
        $resetUrl = $notification->toMail($this->user)->actionUrl;
        $this->get($resetUrl)->assertOk()->assertSee($notification->token);

        $newPassword = 'New-password-456!';
        $payload = [
            'email' => $this->user->email, 'token' => $notification->token,
            'password' => $newPassword, 'password_confirmation' => $newPassword,
        ];
        $this->from($resetUrl)->post(route('password.update'), $payload)
            ->assertRedirect(route(config('cmsConfig.module.user.auth.login') ? 'login.fe' : 'login'))
            ->assertSessionHas('status');
        $this->assertGuest();
        $this->assertTrue(Hash::check($newPassword, $this->user->fresh()->password));
        $this->assertSame($secret, $this->user->fresh()->two_factor_secret);
        $this->from($resetUrl)->post(route('password.update'), $payload)->assertSessionHasErrors('email');

        $this->post(route('login'), ['username' => $this->user->username, 'password' => $newPassword])
            ->assertRedirect(route('two-factor.challenge'));
        $this->assertGuest();
    }

    public function test_guest_cannot_open_security_settings_or_submit_a_challenge_without_password(): void
    {
        $this->get(route('two-factor.settings.show'))->assertRedirect();
        $this->post(route('two-factor.verify'), ['code' => '123456'])->assertRedirect();
        $this->assertGuest();
    }

    public function test_expired_enrollment_cannot_activate_two_factor_authentication(): void
    {
        $this->passwordLogin();
        $response = $this->get(route('two-factor.setup'))->assertOk();
        $secret = $response->viewData('secret');
        $this->withSession(['two_factor.enrollment.expires' => time()-1]);
        $this->post(route('two-factor.confirm'), ['code' => $this->totp->getCurrentOtp($secret)])
            ->assertSessionHasErrors('code');
        $this->assertFalse($this->user->fresh()->hasTwoFactorAuthentication());
        $this->assertGuest();
    }

    public function test_cancel_clears_challenge_and_setup_secret(): void
    {
        $this->passwordLogin();
        $this->get(route('two-factor.setup'))->assertOk();
        $this->post(route('two-factor.cancel'))->assertSessionMissing('two_factor.pending')->assertSessionMissing('two_factor.enrollment');
        $this->assertGuest();
    }

    public function test_guest_setup_cannot_replace_an_already_active_authenticator(): void
    {
        [$secret] = $this->enable();
        $this->passwordLogin();
        $this->get(route('two-factor.setup'))->assertRedirect(route('two-factor.challenge'));
        $this->post(route('two-factor.confirm'), ['code' => $this->totp->getCurrentOtp($secret)])
            ->assertSessionHasErrors('code');
        $this->assertSame($secret, $this->user->fresh()->two_factor_secret);
    }

    public function test_regenerating_recovery_codes_requires_password_and_does_not_flash_codes(): void
    {
        [$secret] = $this->enable();
        $this->actingAs($this->user)->withSession(['two_factor.verified' => $this->twoFactor->marker($this->user)]);
        $this->post(route('two-factor.settings.recovery'), ['current_password' => 'wrong', 'code' => $this->totp->getCurrentOtp($secret)])
            ->assertSessionHasErrors('current_password')->assertSessionMissing('_old_input.code')->assertSessionMissing('_old_input.current_password');
    }

    public function test_login_failure_does_not_store_plaintext_password(): void
    {
        config(['cmsConfig.module.user.auth.login_lock.active' => true]);
        $this->post('/admin/authentication', ['username' => 'member1', 'password' => 'incorrect-password']);
        $this->assertSame('[redacted]', DB::table('user_login_faileds')->value('password'));
    }

    public function test_setup_validation_redirect_has_a_working_get_route(): void
    {
        $this->actingAs($this->user)->post(route('two-factor.settings.start'), ['current_password' => self::PASSWORD]);
        $setupUrl = route('two-factor.settings.setup');
        $this->from($setupUrl)->post(route('two-factor.settings.confirm'), ['code' => 'bad'])
            ->assertRedirect($setupUrl)->assertSessionHasErrors('code');
        $this->get($setupUrl)->assertOk();
    }

    public function test_debug_recording_excludes_setup_secrets_and_recovery_responses(): void
    {
        $filter = new \ReflectionMethod(\Laravel\Telescope\Telescope::class, 'requestIsToApprovedUri');
        foreach (['/two-factor/setup', '/two-factor/challenge', '/account/security', '/account/security/recovery-codes'] as $path) {
            $this->assertFalse($filter->invoke(null, \Illuminate\Http\Request::create($path)));
        }
        $this->assertContains('code', \Laravel\Telescope\Telescope::$hiddenRequestParameters);
        $this->assertContains('recovery_code', \Laravel\Telescope\Telescope::$hiddenRequestParameters);
    }
}
