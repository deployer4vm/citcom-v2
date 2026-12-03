<?php

namespace App\Repositories\Content;

use App\Models\Content\ContentCategory;
use App\Models\Content\ContentCategoryLang;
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

        $this->autoResource['Category'] = ContentCategory::with($filter['with']);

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

        $this->autoResource['Category'] = ContentCategory::class;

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
        $query = ContentCategory::query();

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

        // cek slug
        $checkSlug = $this->categoryExists([['slug', $input['slug']]]);
        if ($checkSlug) {
            $this->error = __('validation.unique', [
                'attribute' => __('content.category.data.slug')
            ]);
            return false;
        }

        // check approval
        $cfgApproval = config('cmsConfig.module.content.approval.category');
        if ($cfgApproval['active'] && Auth::user()->hasRole($cfgApproval['role'])) {
            $input['approval'] = 2;
        }
        
        DB::beginTransaction();

        try {

            $position = ContentCategory::where('section_id', $input['section_id'])->max('position')+1;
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

            Log::error('app\Repositories\Content\CategoryTrait createCategory() : '.$e);

            $this->error =  __('alert.text.create_failed', [
                'attribute' => __('content.category.name')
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

                'post_paginate' => isset($input['config']['post_paginate']) ? $input['config']['post_paginate'] : 0,
                'post_limit' => isset($input['config']['post_limit']) ? $input['config']['post_limit'] : 0,
                'post_order_by' => isset($input['config']['post_order_by']) ? $input['config']['post_order_by'] : 'created_at',
                'post_order_type' => isset($input['config']['post_order_type']) ? $input['config']['post_order_type'] : 'DESC',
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
                ContentCategoryLang::create([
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
                'attribute' => __('content.category.name')
            ]);
            return false;
        }

        // cek slug
        $checkSlug = $this->categoryExists([['slug', $input['slug']]]);
        if ($input['slug'] != $oldCategory['slug'] && $checkSlug) {
            $this->error = __('validation.unique', [
                'attribute' => __('content.category.data.slug')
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
            ContentCategoryLang::where('category_id', $oldCategory['id'])->delete();
            $this->createCategory_SetLanguage($oldCategory['id'], $input);

            DB::commit();
            return $this->getCategory($where);

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\Content\CategoryTrait updateCategory() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('content.category.name')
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
                'attribute' => __('content.category.name')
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

            Log::error('app\Repositories\Content\CategoryTrait updateCategory_Only() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('content.category.name')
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
                'attribute' => __('content.category.name')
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

            Log::error('app\Repositories\Content\CategoryTrait updateCategory_PositionDrag() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('content.category.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Reset Position
     * 
     * @param int $sectionId
     * 
     * @return bool 
     */
    public function updateCategory_ResetPosition(int $sectionId): bool
    {
        try {
            
            $categories = ContentCategory::where('section_id', $sectionId)->get();
            foreach ($categories as $key => $value) {
                    $position = ($key+1);
                    $value->update([
                        'position' => $position
                    ]);
            }

            return true;
            
        } catch (Exception $e) {

            Log::error('app\Repositories\Content\CategoryTrait updateCategory_ResetPosition() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('content.category.name')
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
                'attribute' => __('content.category.name')
            ]);
            return false;
        }

        try {
            
            if ($position >= 1) {
                
                ContentCategory::where('section_id', $oldCategory['section_id'])
                    ->where('position', $position)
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
                    'attribute' => __('content.category.name')
                ]);
                return false;
            }
            
        } catch (Exception $e) {

            Log::error('app\Repositories\Content\CategoryTrait updateCategory_Position() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('content.category.name')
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

        if (empty(Session::get('contentCategoryHits-'.$category['id']))) {
            Session::put('contentCategoryHits-'.$category['id'], $category['id']);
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
        $oldCategory = ContentCategory::withTrashed()->firstWhere($where);
        if (!$oldCategory) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('content.category.name')
            ]);
            return false;
        }

        try {

            if ($oldCategory['locked'] || $oldCategory->posts()->count() > 0) {
                $this->error = __('alert.text.delete_failed_used', [
                    'attribute' => __('content.category.name')
                ]);
                return false;
            }
            
            $oldCategory->langs()->delete();
            $oldCategory->menu()->forceDelete();
            $oldCategory->widgets()->forceDelete();
            $oldCategory->forceDelete();
    
            return true;
            
        } catch (Exception $e) {
            Log::error('app\Repositories\Content\CategoryTrait forceDeleteCategory() : '.$e);

            $this->error = __('alert.text.delete_failed', [
                'attribute' => __('content.category.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }
}