<?php

namespace Tests\Feature;

use App\Facades\Content;
use App\Http\Middleware\UserActivity;
use App\Http\Requests\Content\ContentSectionRequest;
use App\MainCms\Middleware\GlobalData;
use App\MainCms\Models\ContentVote;
use App\MainCms\Models\Member\Member;
use App\MainCms\Services\ContentElection;
use App\Models\Content\ContentPost;
use App\Models\Content\ContentPostLang;
use App\Models\Content\ContentSection;
use App\Models\Content\ContentSectionLang;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Routing\Route;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ContentElectionTest extends TestCase
{
    private ContentSection $election;
    private ContentPost $candidate;
    private User $voter;
    private Member $company;
    private ContentElection $service;

    protected function setUp(): void
    {
        parent::setUp();
        $mysqlDatabase = getenv('CITCOM_ELECTION_TEST_MYSQL_DATABASE');
        if ($mysqlDatabase !== false) {
            $this->assertMatchesRegularExpression('/^citcom_election_test_[a-z0-9_]+$/D', $mysqlDatabase);
            $this->assertContains(config('database.connections.mysql.host'), ['localhost', '127.0.0.1', '::1']);
            config([
                'database.default' => 'mysql',
                'database.connections.mysql.url' => null,
                'database.connections.mysql.database' => $mysqlDatabase,
            ]);
            $this->assertSame($mysqlDatabase, DB::connection()->getDatabaseName());
            $tableCount = DB::scalar('select count(*) from information_schema.tables where table_schema = database()');
            $this->assertSame(0, (int) $tableCount, 'Use an empty MySQL test database.');
        } else {
            $this->assertSame(':memory:', DB::connection()->getDatabaseName());
        }
        Carbon::setTestNow(Carbon::parse('2026-12-03 10:00:00'));
        $this->withoutMiddleware([GlobalData::class, UserActivity::class]);
        view()->getFinder()->prependLocation(__DIR__.'/../Fixtures/Election');

        // Minimal surrounding CMS data; the voting schema below is the actual production migration.
        Schema::create('users', function (Blueprint $table) {
            $table->id(); $table->string('name'); $table->string('email')->unique();
            $table->string('password'); $table->boolean('active')->default(true);
            $table->timestamps(); $table->softDeletes();
        });
        Schema::create('members', function (Blueprint $table) {
            $table->id(); $table->foreignId('user_id')->nullable()->constrained('users');
            $table->integer('approval')->default(1); $table->timestamps(); $table->softDeletes();
        });
        Schema::create('content_sections', function (Blueprint $table) {
            $table->id(); $table->string('slug'); $table->boolean('publish')->default(true);
            $table->integer('approval')->default(1); $table->boolean('public')->default(true);
            $table->boolean('detail')->default(true); $table->timestamps(); $table->softDeletes();
            $table->json('cover')->nullable(); $table->json('banner')->nullable();
        });
        Schema::create('content_posts', function (Blueprint $table) {
            $table->id(); $table->foreignId('section_id')->constrained('content_sections');
            $table->string('slug'); $table->boolean('publish')->default(true);
            $table->integer('approval')->default(1); $table->integer('position')->default(1);
            $table->boolean('public')->default(true);
            $table->json('cover')->nullable(); $table->json('banner')->nullable();
            $table->json('addon_fields')->nullable();
            $table->dateTime('publish_time')->nullable(); $table->dateTime('publish_end')->nullable();
            $table->timestamps(); $table->softDeletes();
        });
        Schema::create('content_section_langs', function (Blueprint $table) {
            $table->unsignedBigInteger('section_id'); $table->string('lang');
            $table->string('name'); $table->text('description')->nullable();
        });
        Schema::create('content_post_langs', function (Blueprint $table) {
            $table->unsignedBigInteger('post_id'); $table->string('lang');
            $table->string('title'); $table->text('intro')->nullable(); $table->text('content')->nullable();
        });
        Schema::create('urls', function (Blueprint $table) {
            $table->id(); $table->string('slug');
            $table->nullableMorphs('urlable'); $table->timestamps(); $table->softDeletes();
        });
        $migration = require base_path('app/MainCms/database/migrations/2026_12_03_000001_add_elections_to_content.php');
        $migration->up();
        (require base_path('app/MainCms/database/migrations/2026_12_09_000001_add_election_closed_at_to_content_sections.php'))->up();

        $this->service = app(ContentElection::class);
        $this->election = $this->makeElection();
        $this->candidate = $this->makeCandidate($this->election);
        $this->voter = $this->makeUser();
        $this->company = Member::create(['user_id' => $this->voter->id, 'approval' => 1]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function makeElection(array $attributes = []): ContentSection
    {
        $section = ContentSection::create(array_merge([
            'slug' => 'election-'.uniqid(), 'publish' => true, 'approval' => 1,
            'public' => true, 'detail' => true, 'election_enabled' => true,
            'election_status' => 'open', 'election_starts_at' => now()->subHour(),
            'election_ends_at' => now()->addHour(),
            'cover' => ['filepath' => null], 'banner' => ['filepath' => null],
        ], $attributes));
        ContentSectionLang::create([
            'section_id' => $section->id, 'lang' => 'en', 'name' => 'CITCOM Election',
            'description' => 'Choose a representative.',
        ]);

        return $section;
    }

    private function makeCandidate(ContentSection $section, array $attributes = []): ContentPost
    {
        $post = ContentPost::create(array_merge([
            'section_id' => $section->id, 'slug' => 'candidate-'.uniqid(),
            'publish' => true, 'approval' => 1, 'position' => 1,
            'cover' => ['filepath' => null], 'banner' => ['filepath' => null],
            'addon_fields' => ['tagline' => 'Candidate introduction'],
        ], $attributes));
        ContentPostLang::create([
            'post_id' => $post->id, 'lang' => 'en', 'title' => 'Candidate '.$post->id,
            'intro' => 'Candidate introduction', 'content' => 'Candidate manifesto',
        ]);

        return $post;
    }

    private function makeUser(): User
    {
        return User::forceCreate([
            'name' => 'Voter', 'email' => uniqid().'@example.test',
            'password' => 'not-used-in-test', 'active' => true,
        ]);
    }

    private function castVote(): ContentVote
    {
        return $this->service->vote($this->election, $this->voter, $this->candidate->id);
    }

    private function prepareDashboard(): void
    {
        (require database_path('migrations/2024_03_08_235533_create_permission_tables.php'))->up();
        Role::create(['name' => 'member', 'guard_name' => 'web']);

        foreach (['document.latest-document-file', 'member.latest-member', 'suggest.latest-suggest'] as $widget) {
            Livewire::component($widget, ElectionDashboardWidgetStub::class);
        }
    }

    public function test_approved_company_can_cast_one_vote(): void
    {
        $vote = $this->castVote();
        $this->assertSame($this->company->id, $vote->member_id);
        $this->assertSame($this->candidate->id, $vote->post_id);
        $this->assertSame(1, ContentVote::count());
    }

    public function test_second_vote_is_rejected_even_after_company_account_changes(): void
    {
        $this->castVote();
        $newAccount = $this->makeUser();
        $this->company->update(['user_id' => $newAccount->id]);

        $this->expectException(ValidationException::class);
        $this->service->vote($this->election, $newAccount, $this->candidate->id);
    }

    public function test_same_company_can_vote_in_a_different_election(): void
    {
        $this->castVote();
        $next = $this->makeElection();
        $candidate = $this->makeCandidate($next);
        $this->service->vote($next, $this->voter, $candidate->id);
        $this->assertSame(2, ContentVote::count());
    }

    public function test_database_rejects_duplicate_company_ballots_independently_of_application_checks(): void
    {
        $this->castVote();
        $otherCandidate = $this->makeCandidate($this->election);
        $this->expectException(QueryException::class);
        DB::table('content_votes')->insert([
            'section_id' => $this->election->id, 'post_id' => $otherCandidate->id,
            'member_id' => $this->company->id, 'user_id' => $this->voter->id, 'created_at' => now(),
        ]);
    }

    public function test_database_rejects_candidate_from_a_different_section(): void
    {
        $other = $this->makeCandidate($this->makeElection());
        $this->expectException(QueryException::class);
        DB::table('content_votes')->insert([
            'section_id' => $this->election->id, 'post_id' => $other->id,
            'member_id' => $this->company->id, 'user_id' => $this->voter->id, 'created_at' => now(),
        ]);
    }

    public function test_database_preserves_ballot_candidate_membership_even_without_model_events(): void
    {
        $this->castVote();
        $other = $this->makeElection();
        $this->expectException(QueryException::class);
        DB::table('content_posts')->where('id', $this->candidate->id)->update(['section_id' => $other->id]);
    }

    #[DataProvider('unavailableElectionProvider')]
    public function test_unavailable_elections_reject_votes(array $attributes): void
    {
        $this->election->update($attributes);
        $this->expectException(ValidationException::class);
        $this->castVote();
    }

    public static function unavailableElectionProvider(): array
    {
        return [
            'ordinary section' => [['election_enabled' => false]],
            'draft' => [['election_status' => 'draft']],
            'closed' => [['election_status' => 'closed']],
            'scheduled' => [['election_starts_at' => '2026-12-03 10:01:00']],
            'end boundary' => [['election_ends_at' => '2026-12-03 10:00:00']],
            'unpublished' => [['publish' => false]],
            'not approved' => [['approval' => 2]],
            'missing schedule' => [['election_ends_at' => null]],
            'invalid schedule' => [['election_ends_at' => '2026-12-03 08:00:00']],
        ];
    }

    public function test_start_boundary_accepts_votes(): void
    {
        $this->election->update(['election_starts_at' => now()]);
        $this->castVote();
        $this->assertSame(1, ContentVote::count());
    }

    public function test_pending_company_cannot_vote(): void
    {
        $this->company->update(['approval' => 2]);
        $this->expectException(ValidationException::class);
        $this->castVote();
    }

    public function test_inactive_account_cannot_vote(): void
    {
        $this->voter->forceFill(['active' => false])->save();
        $this->expectException(ValidationException::class);
        $this->castVote();
    }

    public function test_account_without_a_company_cannot_vote(): void
    {
        $this->expectException(ValidationException::class);
        $this->service->vote($this->election, $this->makeUser(), $this->candidate->id);
    }

    public function test_candidate_from_another_election_cannot_receive_votes(): void
    {
        $otherCandidate = $this->makeCandidate($this->makeElection());
        $this->expectException(ValidationException::class);
        $this->service->vote($this->election, $this->voter, $otherCandidate->id);
    }

    #[DataProvider('unavailableCandidateProvider')]
    public function test_unavailable_candidates_reject_votes(array $attributes): void
    {
        $this->candidate->update($attributes);
        $this->expectException(ValidationException::class);
        $this->castVote();
    }

    public static function unavailableCandidateProvider(): array
    {
        return [
            'unpublished' => [['publish' => false]],
            'not approved' => [['approval' => 2]],
            'future publication' => [['publish_time' => '2026-12-03 11:00:00']],
            'expired publication' => [['publish_end' => '2026-12-03 10:00:00']],
        ];
    }

    public function test_open_election_does_not_expose_results(): void
    {
        $this->withoutExceptionHandling();
        $this->castVote();
        $results = $this->service->results($this->election);
        $this->assertNull($results['total']);
        $this->assertCount(0, $results['candidates']);
        $this->get(route('content.election.show', $this->election->id))
            ->assertOk()->assertDontSee('Total company votes:');
    }

    public function test_closed_election_tallies_unpublished_candidates_without_losing_votes(): void
    {
        $this->castVote();
        $this->candidate->update(['publish' => false]);
        $this->election->update(['election_status' => 'closed']);
        $results = $this->service->results($this->election->fresh());
        $this->assertSame(1, $results['total']);
        $this->assertSame(1, $results['candidates'][0]['votes']);
        $this->get(route('content.election.show', $this->election->id))
            ->assertOk()->assertSee('100.0%');
    }

    public function test_public_election_requires_the_section_to_be_published(): void
    {
        $url = route('content.election.show', $this->election->id);
        $this->get($url)->assertOk()
            ->assertSee('Vote counts and election results will appear after voting closes.');
        $this->election->update(['publish' => false]);
        $this->get($url)->assertNotFound();
    }

    public function test_account_without_company_can_view_candidates_but_cannot_vote(): void
    {
        $user = $this->makeUser();
        $this->actingAs($user)->get(route('member.elections.show', $this->election->id))
            ->assertOk()->assertSee('approved company')->assertDontSee('type="radio"', false);
        $this->post(route('member.elections.vote', $this->election->id), [
            'post_id' => $this->candidate->id, 'confirmed' => 1,
        ])->assertSessionHasErrors('vote');
        $this->assertSame(0, ContentVote::count());
    }

    public function test_guests_and_eligible_members_can_read_public_candidates_without_a_ballot(): void
    {
        $slug = 'pemilihan-ketua-citcom';
        $this->election->update(['slug' => $slug]);
        \Illuminate\Support\Facades\Route::middleware('web')->get('/'.$slug, [
            \App\MainCms\Controllers\Content\ContentSectionController::class, 'read',
        ])->defaults('slug', $slug);

        $this->get('/'.$slug)->assertOk()->assertSee('Candidate introduction');
        $this->actingAs($this->voter);
        foreach (['/'.$slug, route('content.election.show', $this->election->id)] as $url) {
            $this->get($url)->assertOk()->assertSee('Candidate introduction')
                ->assertDontSee('name="post_id"', false)->assertDontSee('data-election-ballot', false)
                ->assertDontSee('Submit company vote');
        }

        $this->post('/elections/'.$this->election->id.'/vote', [
            'post_id' => $this->candidate->id, 'confirmed' => 1,
        ])->assertNotFound();
        $this->assertSame(0, ContentVote::count());
    }

    public function test_submission_ignores_forged_company_identity(): void
    {
        $response = $this->actingAs($this->voter)->post(route('member.elections.vote', $this->election->id), [
            'post_id' => $this->candidate->id, 'confirmed' => 1, 'member_id' => 999, 'user_id' => 999,
        ]);
        $response->assertSessionHasNoErrors()->assertRedirect(route('member.elections.show', $this->election->id));
        $this->assertSame($this->company->id, ContentVote::first()->member_id);
        $this->assertSame($this->voter->id, ContentVote::first()->user_id);
    }

    public function test_submission_requires_explicit_confirmation(): void
    {
        $this->actingAs($this->voter)->post(route('member.elections.vote', $this->election->id), [
            'post_id' => $this->candidate->id,
        ])->assertSessionHasErrors('confirmed');
        $this->assertSame(0, ContentVote::count());
    }

    public function test_voting_form_and_receipt_reflect_company_participation(): void
    {
        $url = route('member.elections.show', $this->election->id);
        $this->actingAs($this->voter)->get($url)->assertOk()->assertSee('type="radio"', false);
        $this->castVote();
        $this->get($url)->assertOk()->assertSee('already been recorded')->assertDontSee('type="radio"', false);
    }

    public function test_vote_history_prevents_candidate_removal_or_reassignment(): void
    {
        $this->castVote();
        try {
            $this->candidate->delete();
            $this->fail('A candidate with election history must remain available.');
        } catch (ValidationException $exception) {
            $this->assertTrue(ContentPost::whereKey($this->candidate->id)->exists());
        }
        $this->expectException(ValidationException::class);
        $this->candidate->update(['section_id' => $this->makeElection()->id]);
    }

    public function test_schedule_and_election_mode_are_locked_after_first_vote(): void
    {
        $this->castVote();
        $this->expectException(ValidationException::class);
        $this->election->update(['election_ends_at' => now()->addDays(2)]);
    }

    public function test_closed_election_with_votes_cannot_reopen(): void
    {
        $this->castVote();
        $this->election->update(['election_status' => 'closed']);
        $this->expectException(ValidationException::class);
        $this->election->update(['election_status' => 'open']);
    }

    public function test_admin_votes_lock_an_already_validated_schedule_and_early_close_publishes_the_tally(): void
    {
        (require database_path('migrations/2024_03_08_235533_create_permission_tables.php'))->up();
        $role = Role::create(['name' => 'webdev', 'guard_name' => 'web']);
        foreach (['content', 'content_section', 'content_section_update'] as $permission) {
            $role->givePermissionTo(Permission::create(['name' => $permission, 'guard_name' => 'web']));
        }
        $this->voter->assignRole($role);
        $this->actingAs($this->voter);

        $otherCandidate = $this->makeCandidate($this->election);
        $urlRecord = $this->election->indexUrl()->create(['slug' => $this->election->slug]);
        $originalEnd = $this->election->election_ends_at->copy();
        $settingsUrl = '/admin/content/section/'.$this->election->id;
        $validateSettings = function (array $changes) use ($settingsUrl, $urlRecord): ContentSectionRequest {
            $request = ContentSectionRequest::create($settingsUrl, 'PUT', array_replace([
                'name_en' => 'CITCOM Election',
                'description_en' => 'Choose a representative.',
                'multiple_lang' => false,
                'slug' => $this->election->slug,
                'url_id' => $urlRecord->id,
                'election_enabled' => '1',
                'election_status' => 'open',
                'election_starts_at' => $this->election->election_starts_at->format('Y-m-d\TH:i'),
                'election_ends_at' => $this->election->election_ends_at->format('Y-m-d\TH:i'),
            ], $changes));
            $route = (new Route(['PUT'], 'admin/content/section/{id}', []))->bind($request);
            $request->setRouteResolver(fn () => $route);
            $request->setContainer($this->app)->setRedirector(app('redirect'));
            $request->validateResolved();

            return $request;
        };

        $pendingSettings = $validateSettings(['election_ends_at' => now()->addDay()->format('Y-m-d\TH:i')]);
        $voteUrl = route('member.elections.vote', $this->election->id);
        $this->post($voteUrl, ['post_id' => $this->candidate->id, 'confirmed' => 1])->assertSessionHasNoErrors();

        $this->assertFalse(Content::updateSection($this->election->id, $pendingSettings->all()));
        $this->assertSame($originalEnd->toDateTimeString(), $this->election->fresh()->election_ends_at->toDateTimeString());
        $this->assertSame('open', $this->election->fresh()->election_status);

        foreach ([$this->candidate, $otherCandidate] as $candidate) {
            $admin = $this->makeUser()->assignRole($role);
            Member::create(['user_id' => $admin->id, 'approval' => 1]);
            $this->actingAs($admin)->post($voteUrl, ['post_id' => $candidate->id, 'confirmed' => 1])
                ->assertSessionHasNoErrors();
        }
        $this->assertSame(3, ContentVote::count());

        $resultsUrl = route('content.section.election.results', $this->election->id);
        $this->get(route('member.elections.show', $this->election->id))->assertOk()
            ->assertSee('after voting closes')->assertDontSee('66.7%');

        $close = $validateSettings(['election_status' => 'closed']);
        $this->assertNotFalse(Content::updateSection($this->election->id, $close->all()), Content::error() ?? '');
        $this->assertTrue(now()->lessThan($originalEnd));
        $this->assertSame($originalEnd->toDateTimeString(), $this->election->fresh()->election_ends_at->toDateTimeString());

        $results = $this->get($resultsUrl)->assertOk()->assertSee('Candidate Tally')
            ->assertSee('66.7%')->assertSee('33.3%')->viewData('data')['results'];
        $this->assertSame(3, $results['total']);
        $this->assertSame([2, 1], $results['candidates']->pluck('votes')->all());
        $this->assertSame([$this->candidate->id, $otherCandidate->id], $results['candidates']->pluck('candidate.id')->all());

        $lateAdmin = $this->makeUser()->assignRole($role);
        Member::create(['user_id' => $lateAdmin->id, 'approval' => 1]);
        $this->actingAs($lateAdmin)->post($voteUrl, ['post_id' => $candidate->id, 'confirmed' => 1])
            ->assertSessionHasErrors('vote');
        $this->assertSame(3, ContentVote::count());
    }

    public function test_section_request_accepts_and_persists_html_datetime_values(): void
    {
        $request = ContentSectionRequest::create('/admin/content/section/store', 'POST', [
            'name_en' => 'Election', 'slug' => 'new-election', 'election_enabled' => '1',
            'election_status' => 'open', 'election_starts_at' => '2026-12-03T09:00',
            'election_ends_at' => '2026-12-03T11:00',
        ]);
        $request->setContainer($this->app)->setRedirector(app('redirect'));
        $request->validateResolved();
        $section = $this->makeElection($request->only([
            'election_enabled', 'election_status', 'election_starts_at', 'election_ends_at',
        ]));
        $this->assertSame('open', $this->service->state($section->fresh()));
    }

    public function test_section_request_preserves_ordinary_content_without_election_fields(): void
    {
        $request = ContentSectionRequest::create('/admin/content/section/store', 'POST', [
            'name_en' => 'News', 'slug' => 'news',
        ]);
        $request->setContainer($this->app)->setRedirector(app('redirect'));
        $request->validateResolved();
        $this->assertFalse($request->boolean('election_enabled'));
        $this->assertNull($request->input('election_starts_at'));
    }

    public function test_member_election_pages_require_login(): void
    {
        $this->get(route('member.elections.index'))->assertRedirect();
        $this->get(route('member.elections.show', $this->election->id))->assertRedirect();
        $this->post(route('member.elections.vote', $this->election->id), [
            'post_id' => $this->candidate->id, 'confirmed' => 1,
        ])->assertRedirect();
        $this->assertSame(0, ContentVote::count());
    }

    public function test_member_can_vote_from_account_pages_and_see_company_receipt_and_closed_results(): void
    {
        $this->actingAs($this->voter)->get(route('member.elections.index'))->assertOk()
            ->assertSee('Choose candidate &amp; vote', false)->assertDontSee('Manage candidates');
        $this->get(route('member.elections.show', $this->election->id))->assertOk()
            ->assertSee('Back to Elections')->assertSee('type="radio"', false)
            ->assertSee(route('member.elections.vote', $this->election->id), false);
        $this->post(route('member.elections.vote', $this->election->id), [
            'post_id' => $this->candidate->id, 'confirmed' => 1,
        ])->assertRedirect(route('member.elections.show', $this->election->id));
        $this->get(route('member.elections.index'))->assertOk()->assertSee('Vote recorded')
            ->assertDontSee('Choose candidate &amp; vote', false);
        $this->post(route('member.elections.vote', $this->election->id), [
            'post_id' => $this->candidate->id, 'confirmed' => 1,
        ])->assertSessionHasErrors('vote');
        $this->assertSame(1, ContentVote::count());
        $this->election->update(['election_status' => 'closed']);
        $this->get(route('member.elections.index'))->assertOk()->assertSee('View results');
        $this->get(route('member.elections.show', $this->election->id))->assertOk()->assertSee('100.0%');
    }

    public function test_member_list_hides_unavailable_elections_and_explains_missing_company(): void
    {
        $this->makeElection(['election_enabled' => false]);
        $this->makeElection(['publish' => false]);
        $this->makeElection(['approval' => 0]);
        $this->makeElection(['detail' => false]);
        $this->makeElection(['election_status' => 'draft']);
        $response = $this->actingAs($this->makeUser())->get(route('member.elections.index'))
            ->assertOk()->assertSee('linked to an approved company')->assertSee('View candidates')
            ->assertDontSee('Choose candidate &amp; vote', false);
        $this->assertSame(1, $response->viewData('data')['elections']->total());
    }

    public function test_member_can_submit_and_confirm_a_ballot_on_the_dashboard(): void
    {
        config(['cmsConfig.module.user.auth.login' => false]);
        $this->prepareDashboard();
        $this->voter->assignRole('member');
        $dashboard = route('dashboard');
        $voteUrl = route('member.dashboard.elections.vote', $this->election->id);
        $dashboardAnchor = $dashboard.'#dashboard-elections';
        $choice = ['post_id' => $this->candidate->id];

        $this->actingAs($this->voter)->get(route('dashboard.fe'))->assertRedirect($dashboard);
        $this->get($dashboard)->assertOk()->assertSee('CITCOM Election')
            ->assertSee('Candidate '.$this->candidate->id)->assertSee($voteUrl, false)
            ->assertSee('type="radio"', false)->assertSee('name="confirmed"', false)
            ->assertDontSee('Total company votes');

        $this->post($voteUrl, $choice)->assertRedirect($dashboardAnchor)
            ->assertSessionHasErrors('confirmed', null, 'dashboardElection');
        $this->assertSame(0, ContentVote::count());
        $this->get($dashboard)->assertOk()->assertSee(__('election.vote_failed'));

        $this->post($voteUrl, $choice + ['confirmed' => 1])->assertRedirect($dashboardAnchor);
        $this->get($dashboard)->assertOk()->assertSee(__('election.vote_success'))
            ->assertSee(__('election.already_voted'))->assertDontSee($voteUrl, false);
        $this->assertDatabaseHas('content_votes', $choice + ['member_id' => $this->company->id]);

        $this->post($voteUrl, $choice + ['confirmed' => 1])->assertRedirect($dashboardAnchor)
            ->assertSessionHasErrors('vote', null, 'dashboardElection');
        $this->assertSame(1, ContentVote::count());

        $this->election->update(['election_status' => 'closed']);
        $this->get($dashboard)->assertOk()->assertSee('100.0%')->assertDontSee($voteUrl, false);
    }

    public function test_member_with_separate_frontend_login_votes_on_the_frontend_dashboard(): void
    {
        config(['cmsConfig.module.user.auth.login' => true, 'cmsConfig.module.user.auth.role_backend' => ['admin']]);
        $this->prepareDashboard();
        $this->voter->assignRole('member');
        $dashboard = route('dashboard.fe');
        $voteUrl = route('member.dashboard.elections.vote', $this->election->id);

        $this->actingAs($this->voter)->get($dashboard)->assertOk()->assertSee($voteUrl, false);
        $sidebar = view('layouts.apps.includes.sidenav')->render();
        $this->assertStringContainsString('href="'.$dashboard.'"', $sidebar);
        $this->post($voteUrl, ['post_id' => $this->candidate->id, 'confirmed' => 1])
            ->assertRedirect($dashboard.'#dashboard-elections');
        $this->get($dashboard)->assertOk()->assertSee(__('election.vote_success'));
    }

    public function test_dashboard_only_offers_ballots_to_eligible_members_in_open_elections(): void
    {
        $this->prepareDashboard();
        $dashboard = route('dashboard');
        $voteUrl = route('member.dashboard.elections.vote', $this->election->id);
        $choice = ['post_id' => $this->candidate->id, 'confirmed' => 1];

        $this->post($voteUrl, $choice)->assertRedirect();
        $this->actingAs($this->voter)->get($dashboard)->assertOk()->assertDontSee('dashboard-elections');
        $this->post($voteUrl, $choice)->assertForbidden();

        $this->voter->assignRole('member');
        $second = $this->makeElection();
        $this->makeCandidate($second);
        $scheduled = $this->makeElection(['election_starts_at' => now()->addMinutes(15)]);
        $upcomingCandidate = $this->makeCandidate($scheduled);
        $unpublished = $this->makeElection(['publish' => false]);
        $hiddenCandidate = $this->makeCandidate($unpublished);
        $this->get($dashboard)->assertOk()->assertSee('id="election-ballot-'.$this->election->id.'"', false)
            ->assertSee('id="election-ballot-'.$second->id.'"', false)->assertSee('NOT STARTED')
            ->assertSee('Candidate '.$upcomingCandidate->id)->assertDontSee('Candidate '.$hiddenCandidate->id)
            ->assertDontSee(route('member.dashboard.elections.vote', $scheduled->id), false);

        $this->company->update(['approval' => 0]);
        $this->get($dashboard)->assertOk()->assertSee(__('election.not_eligible'))->assertDontSee($voteUrl, false);
        $this->post($voteUrl, $choice)->assertSessionHasErrors('vote', null, 'dashboardElection');
        $this->assertSame(0, ContentVote::count());
    }

    public function test_member_without_company_can_render_the_account_navigation(): void
    {
        (require database_path('migrations/2024_03_08_235533_create_permission_tables.php'))->up();
        \Spatie\Permission\Models\Role::create(['name' => 'member', 'guard_name' => 'web']);
        $user = $this->makeUser();
        $user->assignRole('member');
        $this->actingAs($user);
        $sidebar = view('layouts.apps.includes.sidenav')->render();
        $this->assertStringContainsString(route('member.elections.index'), $sidebar);
        $navbar = view('layouts.apps.includes.navbar')->render();
        $this->assertStringNotContainsString('View Minisite', $navbar);
    }

    public function test_feature_elections_list_requires_permissions_and_excludes_ordinary_sections(): void
    {
        (require database_path('migrations/2024_03_08_235533_create_permission_tables.php'))->up();
        $url = route('feature.elections');
        $this->get($url)->assertRedirect();
        $this->actingAs($this->voter)->get($url)->assertForbidden();
        foreach (['feature', 'content', 'content_section'] as $permission) {
            \Spatie\Permission\Models\Permission::create(['name' => $permission, 'guard_name' => 'web']);
            $this->voter->givePermissionTo($permission);
        }
        $this->makeElection(['election_enabled' => false]);
        $response = $this->get($url)->assertOk()->assertSee('Election Results')
            ->assertSee(route('content.section.election.results', $this->election->id), false);
        $this->assertSame(1, $response->viewData('data')['elections']->total());
        $this->assertSame($this->election->id, $response->viewData('data')['elections']->first()->id);
    }

    public function test_admin_results_require_existing_content_permissions_and_wait_for_closing(): void
    {
        $migration = require database_path('migrations/2024_03_08_235533_create_permission_tables.php');
        $migration->up();
        $url = route('content.section.election.results', $this->election->id);
        $this->actingAs($this->voter)->get($url)->assertForbidden();
        foreach (['content', 'content_section'] as $permission) {
            \Spatie\Permission\Models\Permission::create(['name' => $permission, 'guard_name' => 'web']);
            $this->voter->givePermissionTo($permission);
        }
        $this->castVote();
        $this->get($url)->assertOk()->assertSee('after voting closes')->assertDontSee('100.0%');
        $this->election->update(['election_status' => 'closed']);
        $this->get($url)->assertOk()->assertSee('100.0%');
    }

    public function test_committee_can_use_only_the_elections_permission(): void
    {
        (require database_path('migrations/2024_03_08_235533_create_permission_tables.php'))->up();
        (require database_path('migrations/2024_03_08_235806_add_fields_to_permissions_table.php'))->up();
        (require base_path('app/MainCms/database/migrations/2026_12_09_000002_add_elections_permission.php'))->up();
        $permission = Permission::findByName('elections');
        $this->assertSame('Elections', $permission->label);
        Permission::create(['name' => 'feature', 'level' => 0, 'parent_path' => ',2,']);

        $committee = (new Role)->forceFill(['name' => 'committee', 'level' => 6, 'with_permission' => true]);
        $committee->save();
        $committee->syncPermissions(['elections']);
        $operator = $this->makeUser()->assignRole($committee);
        (require base_path('app/MainCms/database/migrations/2026_12_09_000003_move_elections_permission_under_feature.php'))->up();
        $tree = collect(app(\App\Repositories\User\UserAcl::class)->listPermissionTree());
        $this->assertNull($tree->firstWhere('name', 'elections'));
        $this->assertContains('elections', array_column($tree->firstWhere('name', 'feature')['childs'], 'name'));
        $this->assertSame($permission->id, Permission::findByName('elections')->id);

        Schema::table('content_sections', function (Blueprint $table) {
            $table->json('config')->nullable();
            $table->json('addon_fields')->nullable();
        });
        Schema::table('content_posts', function (Blueprint $table) {
            foreach (['multiple_lang', 'locked', 'detail', 'selected'] as $field) {
                $table->boolean($field)->default(false);
            }
            $table->json('config')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
        });
        Schema::create('content_categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('section_id');
            $table->boolean('publish');
            $table->softDeletes();
        });
        $this->election->update(['config' => [
            'post' => true, 'post_order_by' => 'position', 'post_order_type' => 'ASC',
            'category' => false, 'post_selected' => false,
        ]]);
        $otherSection = $this->makeElection(['election_enabled' => false]);
        $otherPost = $this->makeCandidate($otherSection);
        $results = route('content.section.election.results', $this->election->id);
        $live = route('content.section.election.results', ['sectionId' => $this->election->id, 'live' => 1]);
        $export = route('content.section.election.results', ['sectionId' => $this->election->id, 'export' => 1]);

        config(['cmsConfig.module.user.auth.login' => true, 'cmsConfig.module.user.auth.role_backend' => ['admin']]);
        \App\Facades\Feature::shouldReceive('setConfig')->andReturnNull();
        $this->withMiddleware(GlobalData::class);
        $this->actingAs($operator)->get(route('dashboard'))->assertRedirect(route('feature.elections'));
        $this->get(route('feature.elections'))->assertOk()->assertSee('Election Results')
            ->assertSee('Manage Candidates')->assertDontSee('Election Settings')->assertDontSee('Manage Content Sections');
        $this->assertStringContainsString(route('feature.elections'), view('layouts.apps.includes.sidenav')->render());
        $this->get($results)->assertOk()->assertSee('Votes by Candidate');
        $this->get($live)->assertOk();
        $this->get($export)->assertForbidden();
        $this->get(route('content.section.list'))->assertNotFound();
        $this->get(route('content.section.post.list', $otherSection))->assertNotFound();
        $this->get(route('user.list'))->assertNotFound();

        app()->setLocale('en');
        $form = [
            'title_en' => 'New candidate', 'intro_en' => 'Introduction', 'content_en' => 'Candidate statement',
            'slug' => 'new-candidate', 'publish' => 1,
            'cover' => ['file' => '/filemanager/candidate.jpg'], 'banner' => ['file' => '/filemanager/banner.jpg'],
        ];
        $sectionId = $this->election->id;
        $list = route('content.section.post.list', $sectionId);
        $this->get($list)->assertOk()
            ->assertSee(route('content.section.post.create', $sectionId))
            ->assertSee(route('content.section.post.edit', [$sectionId, $this->candidate->id]));
        \App\Facades\User\User::shouldReceive('createUserLog')->twice();
        $this->post(route('content.section.post.store', $otherSection), $form)->assertNotFound();
        $this->putJson(route('content.section.post.update', [$sectionId, $otherPost->id]), $form)->assertNotFound();
        $this->delete(route('content.section.post.delete.force', [$sectionId, $this->candidate->id]))->assertNotFound();
        $this->post(route('content.section.post.store', $sectionId), $form)->assertRedirect($list);
        $newCandidate = ContentPost::where('slug', 'new-candidate')->firstOrFail();
        $this->assertEquals($sectionId, $newCandidate->section_id);
        $form['title_en'] = 'Updated candidate';
        $this->put(route('content.section.post.update', [$sectionId, $newCandidate->id]), $form + ['approval' => 0, 'selected' => 1])
            ->assertRedirect($list);
        $this->assertSame('Updated candidate', $newCandidate->langs()->firstOrFail()->title);
        $this->assertEquals(1, $newCandidate->fresh()->approval);
        $this->assertFalse((bool) $newCandidate->fresh()->selected);

        $this->election->update(['election_status' => 'closed']);
        $this->get($export)->assertOk()->assertDownload('election-results-'.$this->election->id.'.csv');

        $adminRole = (new Role)->forceFill(['name' => 'admin', 'level' => 3, 'with_permission' => true]);
        $adminRole->save();
        $adminRole->givePermissionTo([
            'feature', Permission::create(['name' => 'content']), Permission::create(['name' => 'content_section']),
        ]);
        $this->actingAs($this->makeUser()->assignRole($adminRole))->get(route('feature.elections'))
            ->assertOk()->assertSee('Manage Content Sections');
    }

    public function test_live_tally_updates_for_authorized_admin_roles_and_stays_hidden_from_members(): void
    {
        (require database_path('migrations/2024_03_08_235533_create_permission_tables.php'))->up();
        $permissions = [];
        foreach (['content', 'content_section'] as $permission) {
            $permissions[] = Permission::create(['name' => $permission, 'guard_name' => 'web']);
        }
        $resultUrl = route('content.section.election.results', $this->election->id);
        $liveUrl = route('content.section.election.results', ['sectionId' => $this->election->id, 'live' => 1]);

        $this->voter->givePermissionTo($permissions);
        $this->actingAs($this->voter)->get($resultUrl)->assertOk()
            ->assertSee('after voting closes')->assertDontSee('Votes by Candidate');
        $this->get($liveUrl)->assertForbidden();

        foreach (['admin', 'super', 'webdev'] as $name) {
            $role = Role::create(['name' => $name, 'guard_name' => 'web'])->givePermissionTo($permissions);
            $operator = $this->makeUser()->assignRole($role);
            $this->actingAs($operator)->get($resultUrl)->assertOk()->assertSee('Votes by Candidate');
            $this->get($liveUrl)->assertOk()->assertSee('0 votes')
                ->assertSee('Updated '.now('Asia/Jakarta')->format('H:i:s').' WIB');
        }

        $this->castVote();
        $response = $this->get($liveUrl)->assertOk()->assertSee('1 vote')->assertSee('100.0%');
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $this->actingAs($this->voter)->get(route('member.elections.show', $this->election->id))
            ->assertOk()->assertDontSee('100.0%');
    }

    public function test_election_export_and_closure_timestamp_are_only_available_for_final_results(): void
    {
        (require database_path('migrations/2024_03_08_235533_create_permission_tables.php'))->up();
        foreach (['content', 'content_section'] as $permission) {
            $this->voter->givePermissionTo(Permission::create(['name' => $permission, 'guard_name' => 'web']));
        }

        $url = route('content.section.election.results', $this->election->id);
        $exportUrl = route('content.section.election.results', ['sectionId' => $this->election->id, 'export' => 1]);
        $this->actingAs($this->voter)->get($url)->assertOk()->assertDontSee('Export Results');
        $this->get($exportUrl)->assertForbidden();

        ContentPostLang::where('post_id', $this->candidate->id)->update(['title' => '=TEST()']);
        $this->castVote();
        $this->election->update(['election_status' => 'closed']);
        $this->assertSame('2026-12-03 10:00:00', $this->election->fresh()->election_closed_at->toDateTimeString());
        $expectedTime = $this->election->fresh()->election_closed_at->setTimezone('Asia/Jakarta');
        $this->get($url)->assertOk()->assertSee('Export Results')
            ->assertSee($expectedTime->format('d M Y, H:i:s').' WIB')
            ->assertSee($expectedTime->toIso8601String());
        $csv = $this->get($exportUrl)->assertOk()->assertDownload('election-results-'.$this->election->id.'.csv');
        $content = $csv->streamedContent();
        $this->assertStringContainsString('"'.$expectedTime->toDateTimeString().'",WIB,', $content);
        $this->assertStringContainsString("'=TEST(),1,100.0%,1", $content);

        $scheduled = $this->makeElection(['election_ends_at' => now()]);
        $scheduledResult = route('content.section.election.results', $scheduled->id);
        $this->get($scheduledResult)->assertOk()->assertSee($expectedTime->format('d M Y, H:i:s').' WIB');
        Carbon::setTestNow(now()->addMinute());
        $scheduled->update(['election_status' => 'closed']);
        $this->assertSame('2026-12-03 10:00:00', $scheduled->fresh()->election_closed_at->toDateTimeString());

        DB::table('content_sections')->where('id', $this->election->id)->update(['election_closed_at' => null]);
        $this->get($url)->assertOk()->assertSee('Not recorded');
    }

    public function test_admin_form_renders_existing_schedule_and_validation_fields(): void
    {
        view()->share('errors', new \Illuminate\Support\ViewErrorBag());
        $html = view('apps.contents.section.includes.form-election', ['data' => ['section' => $this->election]])->render();
        $this->assertStringContainsString('2026-12-03T09:00', $html);
        $this->assertStringContainsString('name="election_enabled"', $html);
        $this->assertStringContainsString('aria-controls="election-settings"', $html);
    }

    public function test_voting_migration_can_be_rolled_back_without_removing_cms_content(): void
    {
        $this->castVote();
        $migration = require base_path('app/MainCms/database/migrations/2026_12_03_000001_add_elections_to_content.php');
        $migration->down();
        $this->assertFalse(Schema::hasTable('content_votes'));
        $this->assertFalse(Schema::hasColumn('content_sections', 'election_enabled'));
        $this->assertSame(1, DB::table('content_posts')->count());
    }
}

class ElectionDashboardWidgetStub extends Component
{
    public function render(): string
    {
        return '<div></div>';
    }
}
