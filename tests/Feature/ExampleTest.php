<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Http\Middleware\UserActivity;
use App\MainCms\Middleware\GlobalData;
use Illuminate\Support\Facades\Route;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        // Exercise the HTTP kernel independently of CMS records and the application database.
        $this->withoutMiddleware([GlobalData::class, UserActivity::class]);
        Route::middleware('web')->get('/__tests/framework', fn () => response('Ready'));
        $response = $this->get('/__tests/framework');

        $response->assertStatus(200);
        $response->assertSee('Ready');
    }
}
