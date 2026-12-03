<?php

namespace App\Repositories\Gallery;

use App\Models\Gallery\GalleryCategory;
use App\Models\Gallery\GalleryCategoryLang;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

trait CategoryTrait
{
    /**
     * List
     * 
     * @param array $filter
     * @param int $limit
     * @param bool $withPaginate
     * @param array $orderBy
     */
    public function listCategory(
        array $filter, 
        int $limit = 10, 
        bool $withPaginate = true, 
        array $orderBy = []
    )
    {
        if (!isset($filter['with'])) $filter['with'] = [];

        $this->autoResource['Category'] = GalleryCategory::with($filter['with']);

        if (!empty($filter['q'])) {
            $filter['searchField'] = $this->autoResourceSearchField['Category'];
            $this->autoResource['Category'] = $this->autoResource['Category']
                ->where(function ($m) use ($filter) {
                    $m = $this->_searchString($m, $filter['q'], $filter['searchField']);
                    $m = $m->orWhereHas('langs',function($m2) use ($filter) {
                        $m2->where('lang', config('cmsConfig.system.language.default'))
                            ->whereAny(['name', 'description'], 'LIKE', '%'.$filter['q'].'%');
                    });
                });

            unset($filter['q']);
        }
        
        $return = $this->_list(
            $this->autoResource['Category'],
            $filter,
            $limit,
            $withPaginate,
            $orderBy
        );

        $this->autoResource['Category'] = GalleryCategory::class;

        return $return;
    }

    /**
     * Get Model
     * 
     * @param int|array $where
     * 
     * @return mixed
     */
    public function getCategoryModel($where)
    {
        $query = GalleryCategory::query();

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
    public function createCategory(array $input = [])
    {
        // validation
        if ($this->createCategory_Validate($input) == false)
            return false;

        // check approval
        $cfgApproval = config('cmsConfig.module.gallery.approval.category');
        if ($cfgApproval['active'] && Auth::user()->hasRole($cfgApproval['role'])) {
            $input['approval'] = 2;
        }
        
        DB::beginTransaction();

        try {

            $position = GalleryCategory::max('position')+1;
            $input['position'] = $position;
            
            $create = $this->_autoResourceCreate('createCategory', [$input]);
            if ($create == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            // set language
            $this->createCategory_SetLanguage($create['id'], $input);

            DB::commit();
            return $create;
            
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\Gallery\CategoryTrait createCategory() : '.$e);

            $this->error =  __('alert.text.create_failed', [
                'attribute' => __('gallery.category.name')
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
        private function createCategory_Validate(&$input): bool
        {
            if (isset($input['slug'])) {
                $input['slug'] = Str::slug(strip_tags($input['slug']));
            }

            if (isset($input['cover'])) {
                $input['cover'] = [
                    'filepath' => Str::replace(url('/storage'), '', $input['cover']['file']) ?? null,
                    'title' => $input['cover']['title'] ?? null,
                    'alt' => $input['cover']['alt'] ?? null,        
                ];
            }

            if (isset($input['banner'])) {
                $input['banner'] = [
                    'filepath' => Str::replace(url('/storage'), '', $input['banner']['file']) ?? null,
                    'title' => $input['banner']['title'] ?? null,
                    'alt' => $input['banner']['alt'] ?? null,        
                ];
            }

            $input['config'] = [
                'show_description' => isset($input['config']['show_description']) ? $input['config']['show_description'] : 0,
                'show_cover' => isset($input['config']['show_cover']) ? $input['config']['show_cover'] : 0,
                'show_banner' => isset($input['config']['show_banner']) ? $input['config']['show_banner'] : 0,
                'show_custom_field' => isset($input['config']['show_custom_field']) ? $input['config']['show_custom_field'] : 0,

                'album_paginate' => isset($input['config']['album_paginate']) ? $input['config']['album_paginate'] : 0,
                'album_limit' => isset($input['config']['album_limit']) ? $input['config']['album_limit'] : 0,
                'album_order_by' => isset($input['config']['album_order_by']) ? $input['config']['album_order_by'] : 'position',
                'album_order_type' => isset($input['config']['album_order_type']) ? $input['config']['album_order_type'] : 'ASC',

                'file_paginate' => isset($input['config']['file_paginate']) ? $input['config']['file_paginate'] : 0,
                'file_limit' => isset($input['config']['file_limit']) ? $input['config']['file_limit'] : 0,
                'file_order_by' => isset($input['config']['file_order_by']) ? $input['config']['file_order_by'] : 'position',
                'file_order_type' => isset($input['config']['file_order_type']) ? $input['config']['file_order_type'] : 'ASC',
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
         * @param int $categoryId
         * @param array $input
         * 
         * @return void
         */
        private function createCategory_SetLanguage(int $categoryId, array $input = []): void
        {
            foreach ($this->listLanguage($input['multiple_lang']) as $key => $value) {
                GalleryCategoryLang::create([
                    'category_id' => $categoryId,
                    'lang' => $key,
                    'name' => $input['name_'.$key],
                    'description' => $input['description_'.$key]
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
    public function updateCategory($where, array $input)
    {
        $oldCategory = $this->getCategory($where);
        if (!$oldCategory) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('gallery.category.name')
            ]);
            return false;
        }

         // validation
        if ($this->createCategory_Validate($input) == false)
            return false;

        DB::beginTransaction();

        try {

            $update = $this->_autoResourceUpdate('updateCategory', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            // set language
            GalleryCategoryLang::where('category_id', $oldCategory['id'])->delete();
            $this->createCategory_SetLanguage($oldCategory['id'], $input);

            DB::commit();
            return $this->getCategory($where);

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\Gallery\CategoryTrait updateCategory() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('gallery.category.name')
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
    public function updateCategory_Only($where, array $input)
    {
        $oldCategory = $this->getCategory($where);
        if (!$oldCategory) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('gallery.category.name')
            ]);
            return false;
        }

        try {

            $update = $this->_autoResourceUpdate('updateCategory', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }
            
            return $this->getCategory($where);

        } catch (Exception $e) {

            Log::error('app\Repositories\Gallery\CategoryTrait updateCategory_Only() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('gallery.category.name')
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
    public function updateCategory_PositionDrag($where, int $position)
    {
        $oldCategory = $this->getCategoryModel($where);
        if (!$oldCategory) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('gallery.category.name')
            ]);
            return false;
        }

        try {
            
            $oldCategory->position = $position;
            if (Auth::guard()->check()) {
                $oldCategory->updated_by = Auth::user()['id'];
            }
            $oldCategory->save();

            return $oldCategory;
            
        } catch (Exception $e) {

            Log::error('app\Repositories\Gallery\CategoryTrait updateCategory_PositionDrag() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('gallery.category.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Reset Position
     * 
     * @return bool 
     */
    public function updateCategory_ResetPosition(): bool
    {
        try {
            
            $categorys = GalleryCategory::all();
            foreach ($categorys as $key => $value) {
                    $position = ($key+1);
                    $value->update([
                        'position' => $position
                    ]);
            }

            return true;
            
        } catch (Exception $e) {

            Log::error('app\Repositories\Gallery\CategoryTrait updateCategory_ResetPosition() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('gallery.category.name')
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
    public function updateCategory_Position($where, int $position)
    {
        $oldCategory = $this->getCategoryModel($where);
        if (!$oldCategory) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('gallery.category.name')
            ]);
            return false;
        }

        try {
            
            if ($position >= 1) {
                
                GalleryCategory::where('position', $position)
                    ->update([
                        'position' => $oldCategory['position'],
                    ]);
    
                $oldCategory->position = $position;
                if (Auth::guard()->check()) {
                    $oldCategory->updated_by = Auth::user()['id'];
                }
                $oldCategory->save();

                return $oldCategory;
                
            } else {
                $this->error =  __('alert.text.update_failed', [
                    'attribute' => __('gallery.category.name')
                ]);
                return false;
            }
            
        } catch (Exception $e) {

            Log::error('app\Repositories\Gallery\CategoryTrait updateCategory_Position() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('gallery.category.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Record Hits
     * 
     * @param int|array $where
     * 
     * @return void
     */
    public function updateCategory_recordHits($where): void
    {
        $category = $this->getCategoryModel($where);

        if (empty(Session::get('GalleryCategoryHits-'.$category['id']))) {
            Session::put('GalleryCategoryHits-'.$category['id'], $category['id']);
            $category->hits = ($category['hits']+1);
            $category->timestamps = false;
            $category->save();
        }
    }

    /**
     * Force Delete
     * 
     * @param int|array $where
     * 
     * @return bool
     */
    public function forceDeleteCategory($where): bool
    {
        $oldCategory = GalleryCategory::withTrashed()->firstWhere($where);
        if (!$oldCategory) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('gallery.category.name')
            ]);
            return false;
        }

        try {

            if ($oldCategory['locked'] || $oldCategory->albums()->count() > 0 || $oldCategory->files()->count() > 0) {
                $this->error = __('alert.text.delete_failed_used', [
                    'attribute' => __('gallery.category.name')
                ]);
                return false;
            }
            
            $oldCategory->langs()->delete();
            $oldCategory->menu()->forceDelete();
            $oldCategory->widgets()->forceDelete();
            $oldCategory->forceDelete();
    
            return true;
            
        } catch (Exception $e) {
            Log::error('app\Repositories\Gallery\CategoryTrait forceDeleteCategory() : '.$e);

            $this->error = __('alert.text.delete_failed', [
                'attribute' => __('gallery.category.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }
}