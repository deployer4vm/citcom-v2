<?php

namespace App\Repositories\Page;

use App\Base\BaseRepository;
use App\Facades\Master;
use App\Models\Page\Page as MPage;
use App\Models\Page\PageLang;
use App\Models\Page\PageMedia;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class Page extends BaseRepository implements \App\Contracts\Page
{
    use MediaTrait;

    protected $autoResource = [
        'Page' => MPage::class,
        'Media' => PageMedia::class
    ];

    protected $autoResourceSearchField = [
        'Page' => ['slug'],
    ];

    /**
     * List
     *
     * @param array $filter
     * @param int $limit
     * @param bool $withPaginate
     * @param array $orderBy
     */
    public function listPage(
        array $filter,
        int $limit = 10,
        bool $withPaginate = true,
        array $orderBy = []
    )
    {
        if (!isset($filter['with'])) $filter['with'] = [];

        $this->autoResource['Page'] = MPage::with($filter['with']);

        if (!empty($filter['q'])) {
            $filter['searchField'] = $this->autoResourceSearchField['Page'];
            $this->autoResource['Page'] = $this->autoResource['Page']
                ->where(function ($m) use ($filter) {
                    $m = $this->_searchString($m, $filter['q'], $filter['searchField']);
                    $m = $m->orWhereHas('langs',function($m2) use ($filter) {
                        $m2->where('lang', config('cmsConfig.system.language.default'))
                            ->whereAny(['title', 'intro', 'content'], 'LIKE', '%'.$filter['q'].'%');
                    });
                });

            unset($filter['q']);
        }

        if (isset($filter['tags'])) {
            $this->autoResource['Page'] = $this->autoResource['Page']->whereHas('tags', function ($m) use ($filter) {
                $m->whereHas('tag', function ($m) use ($filter) {
                    $m->where('slug', $filter['tags']);
                });
            });
        }

        if (isset($filter['parent_path']) && $filter['parent_path']) {
            $this->autoResource['Page'] = $this->autoResource['Page']->where('parent_path', 'LIKE', '%,'.$filter['parent_path'].',%');

            unset($filter['parent_path']);
        }

        if (isset($filter['parent_id']) && $filter['parent_id']) {
            $this->autoResource['Page'] = $this->autoResource['Page']->filterByParentId($filter['parent_id'], in_array('is_only_parent', $filter));

            unset($filter['parent_id']);
        }

        $return = $this->_list(
            $this->autoResource['Page'],
            $filter,
            $limit,
            $withPaginate,
            $orderBy
        );

        $this->autoResource['Page'] = MPage::class;

        return $return;
    }

    /**
     * Get Model
     *
     * @param int|array $where
     *
     * @return mixed
     */
    public function getPageModel($where)
    {
        $query = MPage::query();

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
    public function createPage(array $input = [])
    {
        // validation
        if ($this->createPage_Validate($input) == false)
            return false;

        // parent path
        if (!isset($input['parent'])) {
            $input['parent'] = 0;
        }
        $parentPath = $this->createPage_SetParentPath($input['parent']);
        $input['level'] = $parentPath['level'];
        $input['parent_path'] = $parentPath['parent_path'];

        // position
        $input['position'] = $parentPath['position'];

        // check approval
        $cfgApproval = config('cmsConfig.module.page.approval');
        if ($cfgApproval['active'] && Auth::user()->hasRole($cfgApproval['role'])) {
            $input['approval'] = 2;
        }

        DB::beginTransaction();

        try {

            $create = $this->_autoResourceCreate('createPage', [$input]);
            if ($create == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            // set language
            $this->createPage_SetLanguage($create['id'], $input);

            // get model
            $getModel = $this->getPageModel(['id' => $create['id']]);

            // create index
            if (!$create['parent']) {
                $dataIndex['slug'] = $create['slug'];
                $dataIndex['module'] = 'page';
                $createIndeUrl = Master::createUrlAssociate($dataIndex, $getModel);
                if (!$createIndeUrl) {
                    $this->error = Master::error();
                    return false;
                }
            }

            // create tags
            if (isset($input['tags']) && $input['tags']) {
                $createTags = Master::associateTags($input['tags'], $getModel);
                if (!$createTags) {
                    $this->error = Master::error();
                    return false;
                }
            }

            DB::commit();
            return $create;

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\Page\Page createPage() : '.$e);

            $this->error =  __('alert.text.create_failed', [
                'attribute' => __('page.name')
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
        private function createPage_Validate(&$input): bool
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
                'show_intro' => isset($input['config']['show_intro']) ? $input['config']['show_intro'] : 0,
                'show_content' => isset($input['config']['show_content']) ? $input['config']['show_content'] : 0,
                'show_tags' => isset($input['config']['show_tags']) ? $input['config']['show_tags'] : 0,
                'show_cover' => isset($input['config']['show_cover']) ? $input['config']['show_cover'] : 0,
                'show_banner' => isset($input['config']['show_banner']) ? $input['config']['show_banner'] : 0,
                'show_custom_field' => isset($input['config']['show_custom_field']) ? $input['config']['show_custom_field'] : 0,
                'with_child' => isset($input['config']['with_child']) ? $input['config']['with_child'] : 0,

                'child_create' => isset($input['config']['child_create']) ? $input['config']['child_create'] : 0,
                'child_show_intro' => isset($input['config']['child_show_intro']) ? $input['config']['child_show_intro'] : 0,
                'child_show_content' => isset($input['config']['child_show_content']) ? $input['config']['child_show_content'] : 0,
                'child_show_tags' => isset($input['config']['child_show_tags']) ? $input['config']['child_show_tags'] : 0,
                'child_show_cover' => isset($input['config']['child_show_cover']) ? $input['config']['child_show_cover'] : 0,
                'child_show_banner' => isset($input['config']['child_show_banner']) ? $input['config']['child_show_banner'] : 0,
                'child_show_custom_field' => isset($input['config']['child_show_custom_field']) ? $input['config']['child_show_custom_field'] : 0,
                'child_detail' => isset($input['config']['child_detail']) ? $input['config']['child_detail'] : 0,
                'child_paginate' => isset($input['config']['child_paginate']) ? $input['config']['child_paginate'] : 0,
                'child_media' => isset($input['config']['child_media']) ? $input['config']['child_media'] : 0,
                'child_limit' => isset($input['config']['child_limit']) ? $input['config']['child_limit'] : 0,
                'child_order_by' => isset($input['config']['child_order_by']) ? $input['config']['child_order_by'] : 0,
                'child_order_type' => isset($input['config']['child_order_type']) ? $input['config']['child_order_type'] : 0,

                'media' => isset($input['config']['media']) ? $input['config']['media'] : 0,
                'media_full_action' => isset($input['config']['media_full_action']) ? $input['config']['media_full_action'] : 0,
                'media_paginate' => isset($input['config']['media_paginate']) ? $input['config']['media_paginate'] : 0,
                'media_limit' => isset($input['config']['media_limit']) ? $input['config']['media_limit'] : 0,
                'media_order_by' => isset($input['config']['media_order_by']) ? $input['config']['media_order_by'] : 0,
                'media_order_type' => isset($input['config']['media_order_type']) ? $input['config']['media_order_type'] : 0,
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
         * Set Parent Path
         *
         * @param int $parent
         *
         * @return array
         */
        private function createPage_SetParentPath(int $parent) : array
        {
            $getParent = $this->getPage($parent);
            if (!$getParent) {
                $position = MPage::where('level', 0)->count();
                return [
                    'parent_path' => null,
                    'level' => 0,
                    'position' => ($position + 1)
                ];
            }

            $child = MPage::where('parent', $parent)->count();

            $parentPath = $getParent['parent_path'];
            if (!$getParent['parent_path']) {
                $parentPath = $parent.',';
            }

            $convertPath = explode(',', $parentPath);
            $convertPath = array_filter($convertPath);

            if(!in_array($getParent['id'], $convertPath)) {
                array_push($convertPath, $getParent['id']);
            }

            sort($convertPath);
            $convertPath = implode(',', $convertPath);

            return [
                'parent_path' => ','.$convertPath.',',
                'level' => $getParent['level'] + 1,
                'position' => $getParent['position'].','.($child+1),
            ];
        }

        /**
         * Set Language
         *
         * @param int $pageId
         * @param array $input
         *
         * @return void
         */
        private function createPage_SetLanguage(int $pageId, array $input = []): void
        {
            foreach ($this->listLanguage($input['multiple_lang']) as $key => $value) {
                PageLang::create([
                    'page_id' => $pageId,
                    'lang' => $key,
                    'title' => $input['title_'.$key],
                    'intro' => $input['intro_'.$key],
                    'content' => $input['content_'.$key],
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
    public function updatePage($where, array $input)
    {
        $oldPage = $this->getPage($where);
        if (!$oldPage) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('page.name')
            ]);
            return false;
        }

         // validation
        if ($this->createPage_Validate($input) == false)
            return false;

        DB::beginTransaction();

        try {

            $update = $this->_autoResourceUpdate('updatePage', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            // set language
            PageLang::where('page_id', $oldPage['id'])->delete();
            $this->createPage_SetLanguage($oldPage['id'], $input);

            // get model
            $getModel = $this->getPageModel(['id' => $oldPage['id']]);

            // create index
            if (!$oldPage['parent']) {
                $updateIndexUrl = Master::updateUrlAssociate($getModel['indexUrl']['id'], $input['slug']);
                if (!$updateIndexUrl) {
                    $this->error = Master::error();
                    return false;
                }
            }

            // create tags
            if (isset($input['tags'])) {
                $createTags = Master::associateTags($input['tags'], $getModel);
                if (!$createTags) {
                    $this->error = Master::error();
                    return false;
                }
            }

            DB::commit();
            return $this->getPage($where);

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\Page\Page updatePage() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('page.name')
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
    public function updatePage_Only($where, array $input)
    {
        $oldPage = $this->getPage($where);
        if (!$oldPage) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('page.name')
            ]);
            return false;
        }

        try {

            $update = $this->_autoResourceUpdate('updatePage', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            return $this->getPage($where);

        } catch (Exception $e) {

            Log::error('app\Repositories\Page\Page updatePage_Only() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('page.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Reset Position
     *
     * @return bool
     */
    public function updatePage_ResetPosition(): bool
    {
        try {

            $pages = MPage::where('level', 0)->orderBy('id', 'ASC')->get();
            foreach ($pages as $key => $value) {
                $position = ($key+1);

                $childs = MPage::where('parent_path', 'LIKE', '%,'.$value['id'].',%')->get();
                foreach ($childs as $keyChild => $valueChild) {
                    $valueChild->update([
                        'position' => Str::replaceFirst($value['position'], $position, $valueChild['position'])
                    ]);
                }

                $value->update([
                    'position' => $position
                ]);
            }

            return true;

        } catch (Exception $e) {
            Log::error('app\Repositories\Page\Page updatePage_ResetPosition() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('page.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Update Position
     *
     * @param int|array $where
     * @param string position
     * @param array input
     *
     * @return bool|array
     */
    public function updatePage_Position($where, string $position = 'up', array $input = [])
    {
        $oldPage = $this->getPage($where);
        if (!$oldPage) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('page.name')
            ]);
            return false;
        }

        DB::beginTransaction();

        try {

            $convertPosition = explode(',', $oldPage['position']);
            $lastPosition = (int)end($convertPosition);
            $newPosition = $lastPosition-1;
            if ($position == 'down') {
                $newPosition = $lastPosition+1;
            }
            $countPosition = count($convertPosition)-1;
            $convertPosition[$countPosition] = $newPosition;
            $formatNewPosition = implode(',', $convertPosition);

            // update
            $updateToUp = MPage::firstWhere([
                'parent' => $oldPage['parent'],
                'level' => $oldPage['level'],
                'position' => $formatNewPosition
            ]);
            $updateToDown = MPage::firstWhere(['id' => $oldPage['id']]);

            $childToUp = MPage::where('parent_path', 'LIKE', '%,'.$updateToUp['id'].',%')->get();
            $childToDown = MPage::where('parent_path', 'LIKE', '%,'.$oldPage['id'].',%')->get();

            foreach ($childToUp as $key => $value) {
                $value->update([
                    'updated_by' => $input['updated_by'],
                    'position' => Str::replaceFirst($formatNewPosition, $oldPage['position'], $value['position'])
                ]);
            }
            foreach ($childToDown as $key => $value) {
                $value->update([
                    'updated_by' => $input['updated_by'],
                    'position' => Str::replaceFirst($oldPage['position'], $formatNewPosition, $value['position'])
                ]);
            }

            $updateToUp->update([
                'updated_by' => $input['updated_by'],
                'position' => $oldPage['position']
            ]);
            $updateToDown->update([
                'updated_by' => $input['updated_by'],
                'position' => $formatNewPosition
            ]);

            DB::commit();
            return $this->getPage($oldPage['id']);

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\Page\Page updatePage_Position() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('page.name')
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
    public function updatePage_recordHits($where): void
    {
        $page = $this->getPageModel($where);

        if (empty(Session::get('pageHits-'.$page['id']))) {
            Session::put('pageHits-'.$page['id'], $page['id']);
            $page->hits = ($page['hits']+1);
            $page->timestamps = false;
            $page->save();
        }
    }

    /**
     * Force Delete
     *
     * @param int|array $where
     *
     * @return bool
     */
    public function forceDeletePage($where): bool
    {
        $oldPage = MPage::withTrashed()->firstWhere($where);
        if (!$oldPage) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('page.name')
            ]);
            return false;
        }

        try {

            if ($oldPage['locked'] || $oldPage->childs()->count() > 0 || $oldPage->media()->count() > 0) {
                $this->error = __('alert.text.delete_failed_used', [
                    'attribute' => __('page.name')
                ]);
                return false;
            }

            $oldPage->langs()->delete();
            $oldPage->tags()->delete();
            $oldPage->menu()->forceDelete();
            $oldPage->widgets()->forceDelete();
            if (!$oldPage['parent']) {
                $oldPage->indexUrl()->forceDelete();
            }
            $oldPage->forceDelete();

            return true;

        } catch (Exception $e) {
            Log::error('app\Repositories\Page\Page forceDeletePage() : '.$e);

            $this->error = __('alert.text.delete_failed', [
                'attribute' => __('page.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }
}
