<?php

namespace Tests\Feature;

use Alexusmai\LaravelFileManager\Services\ConfigService\ConfigRepository;
use App\Exports\Inquiry\FormExport;
use App\Http\Middleware\PreventRequestForgery;
use App\MainCms\Exports\Member\MemberExport;
use App\Models\Inquiry\Inquiry;
use App\Models\Inquiry\InquiryLang;
use Biscolab\ReCaptcha\ReCaptchaBuilder;
use Illuminate\Foundation\Application;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Intervention\Image\ImageManager;
use Maatwebsite\Excel\Excel;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class FrameworkCompatibilityTest extends TestCase
{
    public function test_mapbox_exposes_only_explicit_public_tokens_to_the_browser(): void
    {
        $publicToken = 'pk.example-public-token';
        config(['services.mapbox.public_token' => $publicToken]);
        $html = view('layouts.web.assets.mapbox-token')->render();
        $this->assertStringContainsString('name="mapbox-access-token"', $html);
        $this->assertStringContainsString($publicToken, $html);

        config(['services.mapbox.public_token' => 'sk.example-private-token']);
        $html = view('layouts.web.assets.mapbox-token')->render();
        $this->assertStringNotContainsString('mapbox-access-token', $html);
        $this->assertStringNotContainsString('example-private-token', $html);

        config(['services.mapbox.public_token' => '']);
        $this->assertSame('', trim(view('layouts.web.assets.mapbox-token')->render()));
    }

    public function test_artisan_server_preserves_php_configuration_and_database_drivers(): void
    {
        $command = new class extends \Illuminate\Foundation\Console\ServeCommand {
            public function forwardConfiguration(array $variables): array
            {
                return array_map(fn ($value, $key) => $this->shouldPassThroughEnvironmentVariable($key) ? $value : false,
                    $variables, array_keys($variables));
            }
        };
        $configuration = [
            'PHPRC' => php_ini_loaded_file() ?: '',
            'PHP_INI_SCAN_DIR' => getenv('PHP_INI_SCAN_DIR') ?: '',
        ];
        $forwarded = array_combine(array_keys($configuration), $command->forwardConfiguration($configuration));
        $process = new \Symfony\Component\Process\Process([
            PHP_BINARY, '-r', 'echo json_encode(["ini" => getenv("PHPRC"), "scan" => getenv("PHP_INI_SCAN_DIR"), "drivers" => PDO::getAvailableDrivers()]);',
        ], base_path(), $forwarded);
        $process->mustRun();
        $result = json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame($configuration['PHPRC'], $result['ini']);
        $this->assertSame($configuration['PHP_INI_SCAN_DIR'], $result['scan']);
        $this->assertSame(\PDO::getAvailableDrivers(), $result['drivers']);
    }

    public function test_requested_runtime_and_framework_are_running(): void
    {
        $this->assertTrue(version_compare(PHP_VERSION, '8.5.0', '>='));
        $this->assertStringStartsWith('13.', Application::VERSION);
        $this->assertSame(':memory:', app('db')->connection()->getDatabaseName());
    }

    public function test_both_cms_translation_paths_remain_available(): void
    {
        $this->assertSame('Election results', __('election.results'));
        $this->assertNotSame('member.name', __('member.name'));
        $this->assertSame('Hasil pemilihan', trans('election.results', [], 'id'));
    }

    public function test_recaptcha_keeps_its_facade_api_and_site_configuration(): void
    {
        config(['recaptcha.api_site_key' => 'test-site-key', 'recaptcha.api_secret_key' => 'test-secret-key']);
        $builder = app('recaptcha');
        $this->assertInstanceOf(ReCaptchaBuilder::class, $builder);
        $this->assertSame('test-site-key', $builder->getApiSiteKey());
        $this->assertStringContainsString('recaptcha', $builder->htmlScriptTagJsApi());
    }

    public function test_file_manager_preserves_disks_and_access_middleware(): void
    {
        $fileManager = app(ConfigRepository::class);
        $this->assertContains('filemanager', $fileManager->getDiskList());
        $this->assertContains('auth', config('file-manager.middleware'));
        $this->assertContains('permission:filemanager', config('file-manager.middleware'));
    }

    public function test_image_processing_works_with_the_updated_file_manager_dependency(): void
    {
        $manager = app('image');
        $this->assertInstanceOf(ImageManager::class, $manager);
        $image = $manager->create(4, 3);
        $this->assertSame(4, $image->width());
        $this->assertSame(3, $image->height());
        $this->assertStringStartsWith("\x89PNG", (string) $image->toPng());
        Storage::fake('filemanager');
        Storage::disk('filemanager')->put('compatibility.png', (string) $image->toPng());
        $response = app(\Alexusmai\LaravelFileManager\FileManager::class)->preview('filemanager', 'compatibility.png');
        $this->assertSame(200, $response->getStatusCode());
        $this->assertStringStartsWith("\x89PNG", $response->getContent());
    }

    public function test_existing_member_export_can_write_an_xlsx_file(): void
    {
        config(['queue.default' => 'sync']);
        Storage::fake('local');
        $path = (new MemberExport(collect()))->store('members.xlsx', 'local', Excel::XLSX);
        Storage::disk('local')->assertExists($path);
        $this->assertStringStartsWith('PK', Storage::disk('local')->get($path));
    }

    public function test_existing_inquiry_export_can_write_an_xlsx_file(): void
    {
        config(['queue.default' => 'sync']);
        Storage::fake('local');
        Schema::create('inquiries', function (Blueprint $table) {
            $table->id(); $table->timestamps(); $table->softDeletes();
        });
        Schema::create('inquiry_langs', function (Blueprint $table) {
            $table->unsignedBigInteger('inquiry_id'); $table->string('lang'); $table->string('name');
        });
        $inquiry = Inquiry::create([]);
        InquiryLang::create(['inquiry_id' => $inquiry->id, 'lang' => 'en', 'name' => 'Compatibility inquiry']);
        $rows = collect([['ip_address' => '127.0.0.1', 'submit_time' => now()]]);
        $path = (new FormExport($inquiry, collect(), $rows))->store('inquiries.xlsx', 'local', Excel::XLSX);
        Storage::disk('local')->assertExists($path);
        $this->assertStringStartsWith('PK', Storage::disk('local')->get($path));
    }

    #[DataProvider('forgeryProtectionProvider')]
    public function test_request_forgery_protection_is_enforced(string $origin, bool $withToken, bool $accepted): void
    {
        $middleware = app(PreventRequestForgery::class);
        $request = Request::create('/elections/1/vote', 'POST', $withToken ? ['_token' => 'test-csrf-token'] : []);
        $request->setLaravelSession(app('session')->driver());
        $request->session()->put('_token', 'test-csrf-token');
        if ($origin !== '') {
            $request->headers->set('Sec-Fetch-Site', $origin);
        }

        // Exercise production middleware behavior; restore the test environment immediately afterward.
        $this->app->instance('env', 'production');
        try {
            if (!$accepted) {
                $this->expectException(TokenMismatchException::class);
            }
            $response = $middleware->handle($request, fn () => new Response('Saved'));
            $this->assertSame('Saved', $response->getContent());
        } finally {
            $this->app->instance('env', 'testing');
        }
    }

    public static function forgeryProtectionProvider(): array
    {
        return [
            'missing token and origin rejected' => ['', false, false],
            'cross-origin without token rejected' => ['cross-site', false, false],
            'valid token accepted' => ['', true, true],
            'same-origin request accepted' => ['same-origin', false, true],
        ];
    }
}
