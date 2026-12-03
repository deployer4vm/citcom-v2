<?php

namespace App\Repositories\Banner;

use App\Base\BaseRepository;
use App\Models\Banner\Banner as MBanner;
use App\Models\Banner\BannerFile;
use App\Models\Banner\BannerLang;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class Banner extends BaseRepository implements \App\Contracts\Banner
{
    use FileTrait;

    protected $autoResource = [
        'Banner' => MBanner::class,
        'File' => BannerFile::class
    ];

    protected $autoResourceSearchField = [];

    /**
     * List
     *
     * @param array $filter
     * @param int $limit
     * @param bool $withPaginate
     * @param array $orderBy
     */
    public function listBanner(
        array $filter,
        int $limit = 10,
        bool $withPaginate = true,
        array $orderBy = []
    )
    {
        if (!isset($filter['with'])) $filter['with'] = [];

        $this->autoResource['Banner'] = MBanner::with($filter['with']);

        if (!empty($filter['q'])) {
            $this->autoResource['Banner'] = $this->autoResource['Banner']
                ->where(function ($m) use ($filter) {
                    $m = $m->orWhereHas('langs',function($m2) use ($filter) {
                        $m2->where('lang', config('cmsConfig.system.language.default'))
                            ->whereAny(['name', 'description'], 'LIKE', '%'.$filter['q'].'%');
                    });
                });

            unset($filter['q']);
        }

        $return = $this->_list(
            $this->autoResource['Banner'],
            $filter,
            $limit,
            $withPaginate,
            $orderBy
        );

        $this->autoResource['Banner'] = MBanner::class;

        return $return;
    }

    /**
     * Get Model
     *
     * @param int|array $where
     *
     * @return mixed
     */
    public function getBannerModel($where)
    {
        $query = MBanner::query();

        if (isset($where['with']) && is_array($where['with'])) {
            $query->with($where['with']);
        }

        if (is_array($where)) {
            $result = $query->firstWhere($where);
        } else {
            $result = $query->findOrFail($where);
        }

        return $result;
    }

    /**
     * Create
     *
     * @param array $input
     *
     * @return bool|array
     */
    public function createBanner(array $input = [])
    {
        // validation
        if ($this->createBanner_Validate($input) == false)
            return false;

        // check approval
        $cfgApproval = config('cmsConfig.module.banner.approval');
        if ($cfgApproval['active'] && Auth::user()->hasRole($cfgApproval['role'])) {
            $input['approval'] = 2;
        }

        DB::beginTransaction();

        try {

            $position = MBanner::max('position')+1;
            $input['position'] = $position;

            $create = $this->_autoResourceCreate('createBanner', [$input]);
            if ($create == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            // set language
            $this->createBanner_SetLanguage($create['id'], $input);

            DB::commit();
            return $create;

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\Banner\Banner createBanner() : '.$e);

            $this->error =  __('alert.text.create_failed', [
                'attribute' => __('banner.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

        /**
         * Validate
         *
         * @param array $input
         *
         * @return bool
         */
        private function createBanner_Validate(&$input): bool
        {
            $input['config'] = [
                'show_description' => isset($input['config']['show_description']) ? $input['config']['show_description'] : 0,
                'show_custom_field' => isset($input['config']['show_custom_field']) ? $input['config']['show_custom_field'] : 0,
                'type_text' => isset($input['config']['type_text']) ? $input['config']['type_text'] : 0,
                'type_image' => isset($input['config']['type_image']) ? $input['config']['type_image'] : 0,
                'type_video' => isset($input['config']['type_video']) ? $input['config']['type_video'] : 0,
                'file_show_title' => isset($input['config']['file_show_title']) ? $input['config']['file_show_title'] : 0,
                'file_show_description' => isset($input['config']['file_show_description']) ? $input['config']['file_show_description'] : 0,
                'file_show_url' => isset($input['config']['file_show_url']) ? $input['config']['file_show_url'] : 0,
                'file_show_custom_field' => isset($input['config']['file_show_custom_field']) ? $input['config']['file_show_custom_field'] : 0,
                'file_full_action' => isset($input['config']['file_full_action']) ? $input['config']['file_full_action'] : 0,
                'file_limit' => isset($input['config']['file_limit']) ? $input['config']['file_limit'] : 0,
                'file_order_by' => isset($input['config']['file_order_by']) ? $input['config']['file_order_by'] : null,
                'file_order_type' => isset($input['config']['file_order_type']) ? $input['config']['file_order_type'] : null,
            ];

            if (isset($input['cf_name'])) {
                $customField = [];
                foreach ($input['cf_name'] as $key => $value) {
                    $customField[$value] = $input['cf_value'][$key];
                }

                $input['custom_fields'] = $customField;
            }

            return true;
        }

        /**
         * Set Language
         *
         * @param int $bannerId
         * @param array $input
         *
         * @return void
         */
        private function createBanner_SetLanguage(int $bannerId, array $input = []): void
        {
            foreach ($this->listLanguage($input['multiple_lang']) as $key => $value) {
                BannerLang::create([
                    'banner_id' => $bannerId,
                    'lang' => $key,
                    'name' => $input['name_'.$key],
                    'description' => $input['description_'.$key],
                ]);
            }
        }

    /**
     * Update
     *
     * @param int|array $where
     * @param array $input
     *
     * @return bool|array
     */
    public function updateBanner($where, array $input)
    {
        $oldBanner = $this->getBanner($where);
        if (!$oldBanner) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('banner.name')
            ]);
            return false;
        }

         // validation
        if ($this->createBanner_Validate($input) == false)
            return false;

        DB::beginTransaction();

        try {

            $update = $this->_autoResourceUpdate('updateBanner', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            // set language
            BannerLang::where('banner_id', $oldBanner['id'])->delete();
            $this->createBanner_SetLanguage($oldBanner['id'], $input);

            DB::commit();
            return $this->getBanner($where);

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\Banner\Banner updateBanner() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('banner.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Update Only
     *
     * @param int|array $where
     * @param array $input
     *
     * @return bool|array
     */
    public function updateBanner_Only($where, array $input)
    {
        $oldBanner = $this->getBanner($where);
        if (!$oldBanner) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('banner.name')
            ]);
            return false;
        }

        try {

            $update = $this->_autoResourceUpdate('updateBanner', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            return $this->getBanner($where);

        } catch (Exception $e) {

            Log::error('app\Repositories\Banner\Banner updateBanner_Only() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('banner.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Update Position Drag
     *
     * @param int|array $where
     * @param int $position
     *
     * @return bool|array|object
     */
    public function updateBanner_PositionDrag($where, int $position)
    {
        $oldBanner = $this->getBannerModel($where);
        if (!$oldBanner) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('banner.name')
            ]);
            return false;
        }

        try {

            $oldBanner->position = $position;
            if (Auth::guard()->check()) {
                $oldBanner->updated_by = Auth::user()['id'];
            }
            $oldBanner->save();

            return $oldBanner;

        } catch (Exception $e) {

            Log::error('app\Repositories\Banner\Banner updateBanner_PositionDrag() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('banner.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Reset Position
     *
     * @return bool
     */
    public function updateBanner_ResetPosition(): bool
    {
        try {

           $banners = MBanner::all();
           foreach ($banners as $key => $value) {
                $position = ($key+1);
                $value->update([
                    'position' => $position
                ]);
           }

           return true;

        } catch (Exception $e) {

            Log::error('app\Repositories\Banner\Banner updateBanner_ResetPosition() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('banner.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Update Position
     *
     * @param int|array $where
     * @param array $input
     *
     * @return bool|array|object
     */
    public function updateBanner_Position($where, int $position)
    {
        $oldBanner = $this->getBannerModel($where);
        if (!$oldBanner) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('banner.name')
            ]);
            return false;
        }

        try {

            if ($position >= 1) {

                MBanner::where('position', $position)
                    ->update([
                        'position' => $oldBanner['position'],
                    ]);

                $oldBanner->position = $position;
                if (Auth::guard()->check()) {
                    $oldBanner->updated_by = Auth::user()['id'];
                }
                $oldBanner->save();

                return $oldBanner;

            } else {
                $this->error =  __('alert.text.update_failed', [
                    'attribute' => __('banner.name')
                ]);
                return false;
            }

        } catch (Exception $e) {

            Log::error('app\Repositories\Banner\Banner updateBanner_Position() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('banner.name')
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
    public function forceDeleteBanner($where): bool
    {
        $oldBanner = MBanner::withTrashed()->firstWhere($where);
        if (!$oldBanner) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('banner.name')
            ]);
            return false;
        }

        try {

            if ($oldBanner['locked'] || $oldBanner->files()->count() > 0) {
                $this->error = __('alert.text.delete_failed_used', [
                    'attribute' => __('banner.name')
                ]);
                return false;
            }

            $oldBanner->langs()->delete();
            $oldBanner->widgets()->forceDelete();
            $oldBanner->forceDelete();

            return true;

        } catch (Exception $e) {
            Log::error('app\Repositories\Banner\Banner forceDeleteBanner() : '.$e);

            $this->error = __('alert.text.delete_failed', [
                'attribute' => __('banner.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }
}
