<?php

namespace App\MainCms\database\seeders;

use App\Models\Feature\Config;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ConfigSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->createGroupDefault();
        $this->createGroupSocialMedia();
        $this->createGroupSEO();
        $this->createGroupPackage();
        $this->createGroupSystem();
    }

    /**
     * Create Group Default
     * proses insert default config ke group "default"
     * 
     * @return void tidak ada return
     */
    private function createGroupDefault(): void
    {
        $configs = [
            [
                'key' => 'logo',
                'name' => 'Logo',
                'show' => true,
            ],
            [
                'key' => 'logo_small',
                'name' => 'Logo Small',
                'show' => true,
            ],
            [
                'key' => 'web_name',
                'name' => 'Website Name',
                'value' => 'CMS Ahdim',
                'show' => true,
            ],
            [
                'key' => 'web_name_short',
                'name' => 'Website Name (Short)',
                'value' => 'CMS',
                'show' => true,
            ],
            [
                'key' => 'web_description',
                'name' => 'Website Description',
                'show' => true,
            ],
            [
                'key' => 'address',
                'name' => 'Address',
                'show' => true,
            ],
            [
                'key' => 'address_2',
                'name' => 'Address 2',
                'show' => true,
            ],
            [
                'key' => 'email',
                'name' => 'Email',
                'show' => true,
            ],
            [
                'key' => 'email_2',
                'name' => 'Email 2',
                'show' => true,
            ],
            [
                'key' => 'fax',
                'name' => 'FAX',
                'show' => true,
            ],
            [
                'key' => 'phone',
                'name' => 'Phone',
                'show' => true,
            ],
            [
                'key' => 'phone_2',
                'name' => 'Phone 2',
                'show' => true,
            ],
            [
                'key' => 'phone_whatsapp',
                'name' => 'Phone / URL Whatsapp',
                'show' => true,
            ],
            [
                'key' => 'content_cover',
                'name' => 'Default Cover',
                'show' => true,
            ],
            [
                'key' => 'content_banner',
                'name' => 'Default Banner',
                'show' => true,
            ],
            [
                'key' => 'content_limit',
                'name' => 'Default Limit',
                'value' => 6,
                'show' => true,
            ]
        ];

        foreach ($configs as $item) {
            Config::create([
                'group' => 'default',
                'key' => $item['key'],
                'name' => $item['name'],
                'value' => isset($item['value']) ? $item['value'] : null,
                'show' => isset($item['show']) ? $item['show'] : true
            ]);
        }
    }

    /**
     * Create Group Social Media
     * proses insert default config ke group "socmed"
     * 
     * @return void tidak ada return
     */
    private function createGroupSocialMedia(): void
    {
        $configs = [
            [
                'key' => 'app_store',
                'name' => 'App Store',
                'show' => true,
            ],
            [
                'key' => 'google_play_store',
                'name' => 'Google Play Store',
                'show' => true,
            ],
            [
                'key' => 'facebook',
                'name' => 'Facebook URL',
                'show' => true,
            ],
            [
                'key' => 'instagram',
                'name' => 'Instagram URL',
                'show' => true,
            ],
            [
                'key' => 'twitter / X',
                'name' => 'Twitter / X URL',
                'show' => true,
            ],
            [
                'key' => 'linkedin',
                'name' => 'LinkedIn URL',
                'show' => true,
            ],
            [
                'key' => 'pinterest',
                'name' => 'Pinterest URL',
                'show' => true,
            ],
            [
                'key' => 'whatsapp',
                'name' => 'WhatsApp URL',
                'show' => true,
            ],
            [
                'key' => 'youtube',
                'name' => 'Youtube URL',
                'show' => true,
            ],
            [
                'key' => 'youtube_id',
                'name' => 'Youtube ID',
                'show' => true,
            ],
            [
                'key' => 'website',
                'name' => 'Website URL',
                'show' => true,
            ]
        ];

        foreach ($configs as $item) {
            Config::create([
                'group' => 'socmed',
                'key' => $item['key'],
                'name' => $item['name'],
                'value' => isset($item['value']) ? $item['value'] : null,
                'show' => isset($item['show']) ? $item['show'] : true
            ]);
        }
    }

    /**
     * Create Group SEO
     * proses insert default config ke group "seo"
     * 
     * @return void tidak ada return
     */
    private function createGroupSEO(): void
    {
        $configs = [
            [
                'key' => 'open_graph',
                'name' => 'Open Graph',
                'show' => true,
            ],
            [
                'key' => 'meta_title',
                'name' => 'Meta Title',
                'value' => 'CMS Ahdim',
                'show' => true,
            ],
            [
                'key' => 'meta_description',
                'name' => 'Meta Description',
                'show' => true,
            ],
            [
                'key' => 'meta_keywords',
                'name' => 'Meta Keywords',
                'show' => true,
            ],
            [
                'key' => 'google_verification',
                'name' => 'Google Verification',
                'show' => true,
            ],
            [
                'key' => 'domain_verification',
                'name' => 'Domain Verification',
                'show' => true,
            ],
            [
                'key' => 'meta_pixel_script',
                'name' => 'Meta Pixel (Script)',
                'show' => true,
            ],
            [
                'key' => 'google_analytic_property_id',
                'name' => 'Property ID',
                'show' => true,
            ],
            [
                'key' => 'google_analytic_file',
                'name' => 'Service Account Credentials',
                'show' => true,
            ],
            [
                'key' => 'google_analytic_script',
                'name' => 'Script',
                'show' => true,
            ],
        ];
        
        foreach ($configs as $item) {
            Config::create([
                'group' => 'seo',
                'key' => $item['key'],
                'name' => $item['name'],
                'value' => isset($item['value']) ? $item['value'] : null,
                'show' => isset($item['show']) ? $item['show'] : true
            ]);
        }
    }

    /**
     * Create Group Package
     * proses insert default config ke group "package"
     */
    private function createGroupPackage(): void
    {
        $configs = [
            [
                'key' => 'recaptcha_version',
                'name' => 'Version',
                'value' => 'v2',
                'show' => true,
            ],
            [
                'key' => 'recaptcha_site_key',
                'name' => 'SITE Key',
                'value' => '6LdFFosgAAAAABz-hYxreXYfAm67fswO1Uka7qkq',
                'show' => true,
            ],
            [
                'key' => 'recaptcha_secret_key',
                'name' => 'SECRET Key',
                'value' => '6LdFFosgAAAAAP_4EJdMR5piMoBecdoAM1Ns-upQ',
                'show' => true,
            ],
            [
                'key' => 'recaptcha_skip_ip',
                'name' => 'Skip IP',
                'show' => true,
            ],
            [
                'key' => 'recaptcha_activate',
                'name' => 'Activate',
                'value' => json_encode([
                    'login_backend' => false,
                    'login' => false,
                    'forgot_password' => false,
                    'activate_account' => false,
                    'register' => false,
                ]),
                'show' => true,
            ],
            [
                'key' => 'tinymce_cdn',
                'name' => 'Tiny MCE (CDN)',
                'value' => 'https://cdn.tiny.cloud/1/cynls13fhdo9olcpjizi7xn6ejexltbnrcgsuev8dzdetp1g/tinymce/6/tinymce.min.js',
                'show' => true,
            ],
            [
                'key' => 'googlemap_key',
                'name' => 'Google Map Key',
                'value' => '',
                'show' => true,
            ]
        ];
        
        foreach ($configs as $item) {
            Config::create([
                'group' => 'package',
                'key' => $item['key'],
                'name' => $item['name'],
                'value' => isset($item['value']) ? $item['value'] : null,
                'show' => isset($item['show']) ? $item['show'] : true
            ]);
        }
    }

    /**
     * Create Group System
     * proses insert default config ke group "system"
     * 
     * @return void tidak ada return
     */
    private function createGroupSystem(): void
    {
        $configs = [
            [
                'key' => 'protocol',
                'name' => 'Protocol',
                'value' => 'https',
                'show' => true,
            ],
            [
                'key' => 'is_single_page',
                'name' => 'Single Page ?',
                'value' => false,
                'show' => true,
            ],
            [
                'key' => 'multiple_lang',
                'name' => 'Multiple Language',
                'value' => true,
                'show' => true,
            ],
            [
                'key' => 'default_lang',
                'name' => 'Default Language',
                'value' => config('app.fallback_locale'),
                'show' => true,
            ],
            [
                'key' => 'system_email',
                'name' => 'System Email',
                'value' => 'developer@cmsahdim.com',
                'show' => true,
            ],
            [
                'key' => 'maintenance',
                'name' => 'Set web on maintenance ?',
                'value' => false,
                'show' => true,
            ],
            [
                'key' => 'cookie_consent',
                'name' => 'Active',
                'value' => false,
                'show' => true,
            ],
            [
                'key' => 'cookie_consent_name',
                'name' => 'Name',
                'value' => 'cms_ahdim_cookie_consent',
                'show' => true,
            ],
            [
                'key' => 'cookie_consent_lifetime',
                'name' => 'Duration',
                'value' => 7,
                'show' => true,
            ]
        ];
        
        foreach ($configs as $item) {
            Config::create([
                'group' => 'system',
                'key' => $item['key'],
                'name' => $item['name'],
                'value' => isset($item['value']) ? $item['value'] : null,
                'show' => isset($item['show']) ? $item['show'] : true
            ]);
        }
    }
}
