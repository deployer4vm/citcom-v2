<?php

namespace App\MainCms\database\seeders;

use App\Models\Master\Url;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UrlSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $urls = [
            [
                'slug' => 'api',
            ],
            [
                'slug' => 'backend',
            ],
            [
                'slug' => 'login',
            ],
            [
                'slug' => 'forgot-password',
            ],
            [
                'slug' => 'reset-password',
            ],
            [
                'slug' => 'register',
            ],
            [
                'slug' => 'activate-account',
            ],
            [
                'slug' => 'admin',
            ],
            [
                'slug' => 'user',
            ],
            [
                'slug' => 'dashboard',
            ],
            [
                'slug' => 'maintenance',
            ],
            [
                'slug' => config('app.fallback_locale'),
            ],
            [
                'slug' => 'search',
            ],
            [
                'slug' => 'rss-feed',
            ],
            [
                'slug' => 'sitemap.xml',
            ],
            [
                'slug' => 'page',
            ],
            [
                'slug' => 'content',
            ],
            [
                'slug' => 'gallery',
            ],
            [
                'slug' => 'inquiry',
            ],
            [
                'slug' => 'member',
            ],
            [
                'slug' => 'document',
            ],
        ];
        
        if (env('TELESCOPE_ENABLED')) {
            $urls[] = [
                'slug' => 'telescope'
            ];
        }

        foreach ($urls as $item) {
            Url::create([
                'slug' => $item['slug'],
                'module' => isset($item['module']) ? $item['module'] : null,
                'urlable_id' => isset($item['id']) ? $item['id'] : null,
                'urlable_type' => isset($item['type']) ? $item['type'] : null,
                'locked' => isset($item['locked']) ? $item['locked'] : 1,
            ]);
        }
    }
}
