<?php

namespace App\Repositories\Master;

use App\Models\Master\Tags\Tag;
use App\Models\Master\Tags\TagLang;
use App\Models\Master\Tags\TagType;
use Exception;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

trait TagsTrait
{
    /**
     * List
     * 
     * @param array $filter
     * @param int $limit
     * @param bool $withPaginate
     * @param array $orderBy
     */
    public function listTags(
        array $filter, 
        int $limit = 10, 
        bool $withPaginate = true, 
        array $orderBy = []
    )
    {
        if (!isset($filter['with'])) $filter['with'] = [];

        $this->autoResource['Tags'] = Tag::with($filter['with']);

        if (!empty($filter['q'])) {
            $filter['searchField'] = $this->autoResourceSearchField['Tags'];
            $this->autoResource['Tags'] = $this->autoResource['Tags']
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
            $this->autoResource['Tags'],
            $filter,
            $limit,
            $withPaginate,
            $orderBy
        );

        $this->autoResource['Tags'] = Tag::class;

        return $return;
    }

    /**
     * Get Tags
     * @override
     * 
     * @param int|array $where
     * 
     * @return mixed
     */
    public function getTagsModel($where)
    {
        $query = Tag::query();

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
    public function createTags(array $input = [])
    {
        if (isset($input['slug'])) {
            $input['slug'] = Str::slug(strip_tags($input['slug']), '_');
        }

        DB::beginTransaction();

        try {
            
            $create = $this->_autoResourceCreate('createTags', [$input]);
            if ($create == false) {
                throw new Exception($this->errorFull());
                return false;
            }
            
            $this->createTags_SetLanguage($create['id'], $input);

            DB::commit();
            return $create;
            
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\Master\TagsTrait createTags() : '.$e);

            $this->error =  __('alert.text.create_failed', [
                'attribute' => __('master.tags.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

        /**
         * Set Language
         * 
         * @param int $tagId
         * @param array $input
         * 
         * @return void
         */
        private function createTags_SetLanguage(int $tagId, array $input = []): void
        {
            foreach ($this->listLanguage($input['multiple_lang']) as $key => $value) {
                TagLang::create([
                    'tag_id' => $tagId,
                    'lang' => $key,
                    'name' => $input['name_'.$key],
                    'description' => $input['description_'.$key],
                ]);
            }
        }

    /**
     * Associate
     * 
     * @param string $tags
     * @param model $model
     * 
     * @return bool
     */
    public function associateTags($tags, $model): bool
    {
        $tags = explode(',', $tags);

        try {

            $modelTags = new Tag;
            foreach ($tags as $key => $value) {
                $name = Str::slug(strip_tags($value), '_');
                $modelTags->updateOrCreate([
                    'slug' => $name
                ], [
                    'created_by' => Auth::user()->id,
                    'slug' => $name,
                ]);

                $getTags = $this->getTags([['slug', $name]]);

                TagLang::updateOrCreate([
                    'tag_id' => $getTags['id'],
                    'lang' => config('cmsConfig.system.language.default')
                ], [
                    'tag_id' => $getTags['id'],
                    'lang' => config('cmsConfig.system.language.default'),
                    'name' => $value
                ]);
            }

            $this->associateTags_createTagType($model, $tags);

            return true;

        } catch (Exception $e) {
            Log::error('app\Repositories\Master\TagsTrait associateTags() : '.$e);

            $this->error = $e->getMessage();
            return false;
        }
    }

        /**
         * Create Tag Type
         * 
         * @param model $model
         * @param array $tags
         * 
         * @return bool
         */
        private function associateTags_createTagType($model, $tags = []): bool
        {
            try {
                
                $tagType = new TagType;
                $model = $tagType->tagable()->associate($model);
                $this->associateTags_deleteTagTypeIfExist($model);

                if (is_array($tags)) {
                    foreach($tags as $name) {
                        $name = Str::slug(strip_tags($name), '_');
                        $tagId = $this->getTags(['slug' => $name])['id'];
                        $tagType->updateOrCreate([
                            'tag_id' => $tagId,
                            'tagable_id' => $model['tagable_id'],
                            'tagable_type' => $model['tagable_type'],
                        ], [
                            'tag_id' => $tagId,
                            'tagable_id' => $model['tagable_id'],
                            'tagable_type' => $model['tagable_type'],
                        ]);
                    }
                }

                return true;

            } catch (Exception $e) {
                Log::error('app\Repositories\Master\TagsTrait associateTags_createTagType() : '.$e);

                $this->error = $e->getMessage();
                return true;
            }
        }

        /**
         * Delete Tag Type If Exist
         * 
         * @param model $model
         * 
         * @return void
         */
        public function associateTags_deleteTagTypeIfExist($model): void
        {
            TagType::where('tagable_id', $model['tagable_id'])
                ->where('tagable_type', $model['tagable_type'])
                ->delete();
        }

    /**
     * Update
     * 
     * @param int|array $where
     * @param array $input
     * 
     * @return bool|array
     */
    public function updateTags($where, array $input)
    {
        $oldTags = $this->getTagsModel($where);
        if (!$oldTags) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('master.tags.name')
            ]);
            return false;
        }

        if (isset($input['slug'])) {
            $input['slug'] = Str::slug(strip_tags($input['slug']), '_');
        }

        DB::beginTransaction();

        try {

            $update = $this->_autoResourceUpdate('updateTags', [$oldTags['id'], $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }
            
            TagLang::where('tag_id', $oldTags['id'])->delete();
            $this->createTags_SetLanguage($oldTags['id'], $input);
            
            DB::commit();
            return $this->getTags($oldTags['id']);

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\Master\TagsTrait updateTags() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('master.tags.name')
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
    public function updateTags_Only($where, array $input)
    {
        $oldTags = $this->getTags($where);
        if (!$oldTags) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('master.tags.name')
            ]);
            return false;
        }

        try {

            $update = $this->_autoResourceUpdate('updateTags', [$oldTags['id'], $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }
            
            return $this->getTags($where);

        } catch (Exception $e) {

            Log::error('app\Repositories\Master\TagsTrait updateTagsOnly() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('master.tags.name')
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
    public function forceDeleteTags($where): bool
    {
        $oldTags = Tag::withTrashed()->firstWhere($where);
        if (!$oldTags) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('master.tags.name')
            ]);
            return false;
        }

        try {

            if ($oldTags->types()->count() > 0) {
                $this->error = __('alert.text.delete_failed_used', [
                    'attribute' => __('master.tags.name')
                ]);
                return false;
            }
            
            $oldTags->langs()->delete();
            $oldTags->forceDelete();
    
            return true;
            
        } catch (Exception $e) {
            Log::error('app\Repositories\Master\TagsTrait forceDeleteTags() : '.$e);

            $this->error = __('alert.text.delete_failed', [
                'attribute' => __('master.tags.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }
}