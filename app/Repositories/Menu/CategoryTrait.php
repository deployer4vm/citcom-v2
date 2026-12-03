<?php

namespace App\Repositories\Menu;

use App\Models\Menu\MenuCategory;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

Trait CategoryTrait
{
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
        if ($this->createWidget_Validate($input) == false)
            return false;

        try {
            
            $create = $this->_autoResourceCreate('createCategory', [$input]);
            if ($create == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            return $create;
            
        } catch (Exception $e) {
            Log::error('app\Repositories\Menu\CategoryTrait createCategory() : '.$e);

            $this->error =  __('alert.text.create_failed', [
                'attribute' => __('menu.category.data.name')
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
        private function createWidget_Validate(&$input): bool
        {
            if (isset($input['code'])) {
                $input['code'] = Str::slug($input['code'], '_');
            }

            $input['config'] = [
                'show_description' => isset($input['config']['show_title']) ? $input['config']['show_description'] : 0,
                'show_image' => isset($input['config']['show_title']) ? $input['config']['show_image'] : 0,
                'show_icon' => isset($input['config']['show_title']) ? $input['config']['show_icon'] : 0,
            ];

            return true;
        }

    /**
     * Update
     * 
     * @param int|array $where
     * @param array $input
     * 
     * @return bool|array
     */
    public function updateCategory($where, array $input = [])
    {
        $oldCategory = $this->getCategory($where);
        if (!$oldCategory) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('menu.category.data.name')
            ]);
            return false;
        }

        // validation
        if ($this->createWidget_Validate($input) == false)
            return false;

        try {
            
            $update = $this->_autoResourceUpdate('updateCategory', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            return $this->getCategory($where);

        } catch (Exception $e) {
            Log::error('app\Repositories\Menu\CategoryTrait updateCategory() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('menu.category.data.name')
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
    public function forceDeleteCategory($where): bool
    {
        $oldCategory = MenuCategory::withTrashed()->firstWhere($where);
        if (!$oldCategory) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('menu.category.data.name')
            ]);
            return false;
        }

        try {

            if ($oldCategory['locked'] || $oldCategory->menu()->count() > 0) {
                $this->error = __('alert.text.delete_failed_used', [
                    'attribute' => __('menu.name')
                ]);
                return false;
            }
            
            $oldCategory->forceDelete();
    
            return true;
            
        } catch (Exception $e) {
            Log::error('app\Repositories\Menu\CategoryTrait forceDeleteCategory() : '.$e);

            $this->error = __('alert.text.delete_failed', [
                'attribute' => __('menu.category.data.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }
}