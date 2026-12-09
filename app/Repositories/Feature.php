<?php

namespace App\Repositories;

use App\Base\BaseRepository;
use App\Models\Feature\Config;
use Exception;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class Feature extends BaseRepository implements \App\Contracts\Feature
{
    protected $autoResource = [
        'Config' => Config::class,
        'Notification' => DatabaseNotification::class,
    ];

    protected $autoResourceSearchField = [
        'Notification' => [],
    ];

    /**
     * NOTIFICATION
     * =========================================================================
     */

    /**
     * List Notification
     * 
     * @param array $filter
     * @param int $limit
     * @param bool $withPaginate
     * @param array $orderBy
     */
    public function listNotification(
        array $filter, 
        int $limit = 10, 
        bool $withPaginate = true, 
        array $orderBy = []
    )
    {
        if (!isset($filter['with'])) $filter['with'] = [];

        $this->autoResource['Notification'] = DatabaseNotification::with($filter['with']);

        if (!empty($filter['id'])) {
            $this->autoResource['Notification'] = $this->autoResource['Notification']->where('id', $filter['id']);
            unset($filter['id']);
        }

        if (!empty($filter['q'])) {
            $this->autoResource['Notification'] = $this->autoResource['Notification']->when($filter['q'], function ($query, $q) {
                $query->where('data->title', 'like', '%'.$q.'%')
                    ->orWhere('data->body', 'like', '%'.$q.'%');
            });

            unset($filter['q']);
        }

        if (isset($filter['status'])) {
            if ($filter['status'] == '0') {
                $this->autoResource['Notification'] = $this->autoResource['Notification']->whereNull('read_at');
            }

            if ($filter['status'] == '1') {
                $this->autoResource['Notification'] = $this->autoResource['Notification']->whereNotNull('read_at');
            }

            unset($filter['status']);
        }

        $return = $this->_list(
            $this->autoResource['Notification'],
            $filter,
            $limit,
            $withPaginate,
            $orderBy
        );

        $this->autoResource['Notification'] = DatabaseNotification::class;

        return $return;
    }

    /**
     * CONFIGURATION
     * =========================================================================
     */

    /**
     * Update Config
     * 
     * @param string $group
     * @param request $request
     * 
     * @return bool
     */
    public function updateConfig(string $group, $request): bool
    {
        try {

            $input = $request->all();
            foreach (config('cmsConfig.system.recaptcha.activate') as $key => $value) {
                $input['recaptcha_activate'][$key] = isset($input['recaptcha_activate'][$key]) ? (bool)$input['recaptcha_activate'][$key] : false;
            }

            foreach ($input as $key => $value) {

                $isUpload = in_array($key, ['logo', 'logo_small', 'content_cover', 'content_banner', 'google_analytic_file']);
                if ($isUpload) {
                    if ($request->hasFile($key)) {
                        if ($key == 'google_analytic_file') {
                            $file = $request->file($key);
                            $fileExtension = $file->getClientOriginalExtension();
                            if ($fileExtension != 'json') {
                                $this->error = __('alert.text.update_failed', [
                                    'attribute' => __('feature.config.name')
                                ]);
                                return false;
                            }
    
                            $fileName = 'service-account-credentials.'.$fileExtension;
                            Storage::put('analytics/'.$fileName, file_get_contents($file));
                            $value = $fileName;
    
                        } else {
                            $file = $request->file($key);
                            $filename = Str::replace(' ', '-', $file->getClientOriginalName());
                            Storage::delete(config('cmsConfig.system.file.config.path').$input['old_'.$key]);
                            Storage::put(config('cmsConfig.system.file.config.path').$filename, file_get_contents($file));
                            $value = $filename;
                        }
                    } else {
                        $value = $this->getConfig([['group', $group], ['key', $key]])['value'];
                    }
                }

                if ($key == 'protocol') {

                    switch ($value) {
                        case 'https':
                            $protocolFile = '.https';
                            break;
                        case 'https_www':
                            $protocolFile = '.https-www';
                            break;
                        default:
                            $protocolFile = '.http';
                            break;
                    }

                    File::copy(public_path('protocol/'.$protocolFile), public_path('.htaccess'));
                }

                if (is_array($value)) {
                    $value = json_encode($value);
                }

                Config::where(['group' => $group, 'key' => $key, 'show' => 1])->update([
                    'value' => $value
                ]);
            }
            
            return true;
            
        } catch (Exception $e) {
            Log::error('app\Repositories\Feature updateConfig() : '.$e);

            $this->error = __('alert.text.update_failed', [
                'attribute' => __('feature.config.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Delete File
     * 
     * @param int|array $where
     * 
     * @return bool
     */
    public function deleteFile($where): bool
    {
        $config = $this->getConfig($where);
        if (!$config) {
            $this->error = __('alert.text.read_success', [
                'attribute' => __('feature.config.name')
            ]);
            return false;
        }

        try {

            Storage::delete(config('cmsConfig.system.file.config.path').$config['value']);
            $this->_autoResourceUpdate('updateConfig', [$where, [
                'value' => null
            ]]);

            return true;

        } catch (Exception $e) {
            Log::error('app\Repositories\Feature deleteFile() : '.$e);

            $this->error = __('feature.config.alert.delete_file_failed').' : '.$e->getMessage();
            return false;
        }
    }
    
    /**
     * Set Config
     * Untuk set data config dari db agar bisa dipanggil, contoh :
     * config('cmsConfig.web.{group}.{key}')
     * 
     * @return void
     */
    public function setConfig(): void
    {
        $configs = Config::select('group', 'key', 'value')->get();
        
        $setConfigs = [];
        foreach ($configs as $key => $value) {
            $setConfigs[$value['group']][$value['key']] = $value['value'];
        }
        
        $config = app('config');

        // cmsConfig
        $config->set('cmsConfig.website', $setConfigs);
        // mail
        $config->set('mail.from.address', $setConfigs['system']['system_email']);
        // cmsConfig.website
        $this->setConfig_CmsConfigWebsite($setConfigs);
        // cmsConfig.package
        $this->setConfig_CmsConfigPackage($setConfigs);
        // cmsConfig.system
        $this->setConfig_CmsConfigSystem($setConfigs);
    }

        /**
         * Set Cms Config Website
         * Untuk set custom value cmsConfig.website
         * 
         * @param array $configs
         * 
         * @return void
         */
        private function setConfig_CmsConfigWebsite(array $configs): void
        {
            $config = app('config');
            $configPath = config('cmsConfig.system.file.config.path');

            $config->set('app.name', $configs['default']['web_name']);

            // logo
            $logo = asset(config('cmsConfig.system.file.config.logo.file'));
            if ($configs['default']['logo'])
                $logo = Storage::url($configPath.$configs['default']['logo']);
            $config->set('cmsConfig.website.default.logo', $logo);

            // logo small
            $logoSmall = asset(config('cmsConfig.system.file.config.logo_small.file'));
            if ($configs['default']['logo_small'])
                $logoSmall = Storage::url($configPath.$configs['default']['logo_small']);
            $config->set('cmsConfig.website.default.logo_small', $logoSmall);

            // content cover
            $contentCover = asset(config('cmsConfig.system.file.config.content_cover.file'));
            $customContentCover = $configs['default']['content_cover'];
            if ($customContentCover && Storage::exists($configPath.$customContentCover)) {
                $contentCover = Storage::url($configPath.$customContentCover);
            }
            $config->set('cmsConfig.website.default.content_cover', $contentCover);

            // content banner
            $contentBanner = asset(config('cmsConfig.system.file.config.content_banner.file'));
            if ($configs['default']['content_banner'])
                $contentBanner = Storage::url($configPath.$configs['default']['content_banner']);
            $config->set('cmsConfig.website.default.content_banner', $contentBanner);

            // open graph
            $openGraph = asset(config('cmsConfig.system.file.config.open_graph.file'));
            if ($configs['seo']['open_graph'])
                $openGraph = Storage::url($configPath.$configs['seo']['open_graph']);
            $config->set('cmsConfig.website.seo.open_graph', $openGraph);
        }

        /**
         * Set Cms Config Package
         * Untuk set custom value cmsConfig.package
         * 
         * @param array $configs
         * 
         * @return void
         */
        private function setConfig_CmsConfigPackage(array $configs): void
        {
            $config = app('config');

            // seo
            $config->set('analytics.property_id', $configs['seo']['google_analytic_property_id']);
            
            if (isset($configs['package'])) {
                // recaptcha
                $config->set('recaptcha.version', ($configs['package']['recaptcha_version'] ?? 'v2'));
                $config->set('recaptcha.api_site_key', $configs['package']['recaptcha_site_key']);
                $config->set('recaptcha.api_secret_key', $configs['package']['recaptcha_secret_key']);

                $skipIP = $configs['package']['recaptcha_skip_ip'] ? explode(',', $configs['package']['recaptcha_skip_ip']) : [];
                $config->set('recaptcha.skip_ip', $skipIP);
                $config->set('cmsConfig.website.package.recaptcha_activate', 
                    json_decode($configs['package']['recaptcha_activate'], true));

            }

            if (isset($configs['system'])) {
                // cookie
                $config->set('cookie-consent.enabled', ($configs['system']['cookie_consent'] ?? false));
                $config->set('cookie-consent.cookie_name', $configs['system']['cookie_consent_name']);
                $config->set('cookie-consent.cookie_lifetime', $configs['system']['cookie_consent_lifetime']);
            }
        }

        /**
         * Set Cms Config System
         * Untuk set custom value cmsConfig.system
         * 
         * @param array $configs
         * 
         * @return void
         */
        private function setConfig_CmsConfigSystem(array $configs): void
        {
            $config = app('config');

            $config->set('cmsConfig.system.maintenance.active', $configs['system']['maintenance']);
            $config->set('cmsConfig.system.languge.multiple', $configs['system']['multiple_lang']);
            $config->set('cmsConfig.system.languge.default', $configs['system']['default_lang']);
        }

    /**
     * OTHER
     * =========================================================================
     */

    /**
     * List Language
     * 
     * @return array
     */
    public function setLanguages(): array
    {
        foreach (config('cmsConfig.system.language.list', []) as $key => $value) {
            $languages[$key] = $value;

            // url switcher
            $languages[$key]['url_switcher'] = $this->setLanguages_UrlSwitcher($key);
        }

        return $languages;
    }

        /**
         * URL Switcher
         * 
         * @param string $code
         * 
         * @return string
         */
        private function setLanguages_UrlSwitcher(string $code): string
        {
            $fullUrl = URL::full();
            $fullUrl = str_replace(url('/'), '', $fullUrl);
            
            if ($code != config('cmsConfig.system.language.default')) {
                $fullUrl = url($code.$fullUrl);
            } else {
                $fullUrl = url($fullUrl);
            }

            $newUrl = $fullUrl;

            return $newUrl;
        }
}
