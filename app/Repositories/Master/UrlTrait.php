<?php

namespace App\Repositories\Master;

use App\Models\Master\Url;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

trait UrlTrait
{
    /**
     * List URL Module
     * 
     * @return array
     */
    public function listUrlModule()
    {
        return config('cmsSystem.modules.index_url');
    }

    /**
     * Create
     * 
     * @param array $input
     * 
     * @return bool|array
     */
    public function createUrl(array $input = [])
    {
        $input['slug'] = Str::slug($input['slug']);

        try {
            
            $create = $this->_autoResourceCreate('createUrl', [$input]);
            if ($create == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            return $create;
            
        } catch (Exception $e) {
            Log::error('app\Repositories\Master\UrlTrait createUrl() : '.$e);

            $this->error =  __('alert.text.create_failed', [
                'attribute' => __('master.url.data.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Create Associate
     * 
     * @param array $data
     * @param Model $model
     * 
     * @return object
     */
    public function createUrlAssociate(array $data, $model)
    {
        $indexUrl = new Url;
        $indexUrl->slug = $data['slug'];
        $indexUrl->module = $data['module'];
        $indexUrl->locked = 1;
        $indexUrl->urlable()->associate($model);
        $indexUrl->save();

        return $indexUrl;
    }

    /**
     * Update
     * 
     * @param int|array $where
     * @param array $input
     * 
     * @return bool|array
     */
    public function updateUrl($where, array $input = [])
    {
        $oldUrl = $this->getUrl($where);
        if (!$oldUrl) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('master.url.data.name')
            ]);
            return false;
        }

        $input['slug'] = Str::slug($input['slug']);

        try {
            
            $update = $this->_autoResourceUpdate('updateUrl', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            return $this->getUrl($where);

        } catch (Exception $e) {
            Log::error('app\Repositories\Master\UrlTrait updateUrl() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('master.api.data.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Update Associate
     * 
     * @param int|array $where
     * @param string $slug
     * 
     * @return bool|array
     */
    public function updateUrlAssociate($where, string $slug)
    {
        $oldUrl = $this->getUrl($where);
        if (!$oldUrl) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('master.url.data.name')
            ]);
            return false;
        }

        try {
            
            $update = $this->_autoResourceUpdate('updateUrl', [$where, [
                'slug' => $slug
            ]]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            return $this->getUrl($where);

        } catch (Exception $e) {
            Log::error('app\Repositories\Master\UrlTrait updateUrlAssociate() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('master.url.data.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Force Delete
     * 
     * @param int|array $where
     * 
     * @return bool
     */
    public function forceDeleteUrl($where): bool
    {
        $oldUrl = Url::withTrashed()->firstWhere($where);
        if (!$oldUrl) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('master.url.data.name')
            ]);
            return false;
        }

        try {

            if ($oldUrl['locked'] || $oldUrl['module']) {
                $this->error = __('alert.text.delete_failed_used', [
                    'attribute' => __('master.url.data.name')
                ]);
                return false;
            }
            
            $oldUrl->forceDelete();
    
            return true;
            
        } catch (Exception $e) {
            Log::error('app\Repositories\Master\UrlTrait forceDeleteUrl() : '.$e);
            
            $this->error = __('alert.text.delete_failed', [
                'attribute' => __('master.url.data.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }
}