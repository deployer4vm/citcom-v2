<?php

namespace App\Repositories\Master;

use App\Models\Master\Api;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

trait ApiTrait
{
    /**
     * List API Module
     * 
     * @return array
     */
    public function listApiModule()
    {
        return config('cmsSystem.modules.api');
    }

    /**
     * List
     * 
     * @param array $filter
     * @param int $limit
     * @param bool $withPaginate
     * @param array $orderBy
     */
    public function listApi(
        array $filter, 
        int $limit = 10, 
        bool $withPaginate = true, 
        array $orderBy = []
    )
    {
        if (!isset($filter['with'])) $filter['with'] = [];

        $this->autoResource['Api'] = Api::with($filter['with']);

        if (!empty($filter['q'])) {
            $filter['searchField'] = $this->autoResourceSearchField['Api'];
            $this->autoResource['Api'] = $this->autoResource['Api']
                ->where(function ($m) use ($filter) {
                    $m = $this->_searchString($m, $filter['q'], $filter['searchField']);
                });

            unset($filter['q']);
        }

        if (isset($filter['active'])) {
            $filter[] = ['active', $filter['active']];
            unset($filter['active']);
        }

        $return = $this->_list(
            $this->autoResource['Api'],
            $filter,
            $limit,
            $withPaginate,
            $orderBy
        );

        $this->autoResource['Api'] = Api::class;

        return $return;
    }

    /**
     * Create
     * 
     * @param array $input
     * 
     * @return bool|array
     */
    public function createApi(array $input = [])
    {
        $input['api_key'] = $this->generateApi()['key'];
        $input['api_secret'] = $this->generateApi()['secret'];

        if (!isset($input['ip_address'])) {
            $input['ip_address'] = [];
        }

        foreach ($this->listApiModule() as $key => $value) {
            $input['modules'][$key] = isset($input['modules'][$key]) ? $input['modules'][$key] : '0';
        }

        try {
            
            $create = $this->_autoResourceCreate('createApi', [$input]);
            if ($create == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            return $create;
            
        } catch (Exception $e) {
            Log::error('app\Repositories\Master\ApiTrait createApi() : '.$e);

            $this->error =  __('alert.text.create_failed', [
                'attribute' => __('master.api.data.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

        /**
         * Generate
         * 
         * @param int $lenghtKey
         * @param int $lenghtSecret
         * 
         * @return array
         */
        private function generateApi($lenghtKey = 16, $lenghtSecret = 19): array
        {
            do {
                $apiKey = Str::random($lenghtKey);
            } while (Api::where('api_key', $apiKey)->count());

            do {
                $apiSecret = Str::random($lenghtSecret);
            } while (Api::where('api_secret', $apiSecret)->count());

            return [
                'key' => $apiKey,
                'secret' => $apiSecret
            ];
        }

    /**
     * Update
     * 
     * @param int|array $where
     * @param array $input
     * 
     * @return bool|array
     */
    public function updateApi($where, array $input = [])
    {
        $oldApi = $this->getApi($where);
        if (!$oldApi) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('master.api.data.name')
            ]);
            return false;
        }

        if (!isset($input['ip_address'])) {
            $input['ip_address'] = [];
        }

        foreach ($this->listApiModule() as $key => $value) {
            $input['modules'][$key] = isset($input['modules'][$key]) ? $input['modules'][$key] : 0;
        }

        try {
            
            $update = $this->_autoResourceUpdate('updateApi', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            return $this->getApi($where);

        } catch (Exception $e) {
            Log::error('app\Repositories\Master\ApiTrait updateApi() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('master.api.data.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Regenerate
     * 
     * @param int|array $where
     * 
     * @return bool|array $where
     */
    public function regenerateApi($where)
    {
        $oldApi = $this->getApi($where);
        if (!$oldApi) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('master.api.data.name')
            ]);
            return false;
        }

        $input['api_key'] = $this->generateApi()['key'];
        $input['api_secret'] = $this->generateApi()['secret'];
        $input['updated_by'] = Auth::guard()->check() ? Auth::user()['id'] : $oldApi['updated_by'];

        try {
            
            $update = $this->_autoResourceUpdate('updateApi', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            return $this->getApi($where);

        } catch (Exception $e) {
            Log::error('app\Repositories\Master\ApiTrait regenerateApi() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('master.api.data.name')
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
    public function forceDeleteApi($where): bool
    {
        $oldApi = Api::withTrashed()->firstWhere($where);
        if (!$oldApi) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('master.api.data.name')
            ]);
            return false;
        }

        try {
            
            $oldApi->forceDelete();
    
            return true;
            
        } catch (Exception $e) {
            Log::error('app\Repositories\Master\ApiTrait forceDeleteApi() : '.$e);
            
            $this->error = __('alert.text.delete_failed', [
                'attribute' => __('master.api.data.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }
}