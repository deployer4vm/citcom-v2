<?php

namespace App\Repositories\Content;

use App\Facades\Master;
use App\Models\Content\ContentSection;
use App\Models\Content\ContentSectionLang;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

trait SectionTrait
{
    /**
     * List
     *
     * @param array $filter
     * @param int $limit
     * @param bool $withPaginate
     * @param array $orderBy
     */
    public function listSection(
        array $filter,
        int $limit = 10,
        bool $withPaginate = true,
        array $orderBy = []
    )
    {
        if (!isset($filter['with'])) $filter['with'] = [];

        $this->autoResource['Section'] = ContentSection::with($filter['with']);

        if (!empty($filter['q'])) {
            $filter['searchField'] = $this->autoResourceSearchField['Section'];
            $this->autoResource['Section'] = $this->autoResource['Section']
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
            $this->autoResource['Section'],
            $filter,
            $limit,
            $withPaginate,
            $orderBy
        );

        $this->autoResource['Section'] = ContentSection::class;

        return $return;
    }

    /**
     * Get Model
     *
     * @param int|array $where
     *
     * @return mixed
     */
    public function getSectionModel($where)
    {
        $query = ContentSection::query();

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
    public function createSection(array $input = [])
    {
        // validation
        if ($this->createSection_Validate($input) == false)
            return false;

        // check approval
        $cfgApproval = config('cmsConfig.module.content.approval.section');
        if ($cfgApproval['active'] && Auth::user()->hasRole($cfgApproval['role'])) {
            $input['approval'] = 2;
        }

        DB::beginTransaction();

        try {

            $position = ContentSection::max('position')+1;
            $input['position'] = $position;

            $create = $this->_autoResourceCreate('createSection', [$input]);
            if ($create == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            // set language
            $this->createSection_SetLanguage($create['id'], $input);

            // get model
            $getModel = $this->getSectionModel(['id' => $create['id']]);

            // create index
            $dataIndex['slug'] = $create['slug'];
            $dataIndex['module'] = 'content_section';
            $createIndeUrl = Master::createUrlAssociate($dataIndex, $getModel);
            if (!$createIndeUrl) {
                $this->error = Master::error();
                return false;
            }

            DB::commit();
            return $create;

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\Content\SectionTrait createSection() : '.$e);

            $this->error =  __('alert.text.create_failed', [
                'attribute' => __('content.section.name')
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
        private function createSection_Validate(&$input): bool
        {
            unset($input['election_closed_at']);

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

                'category' => isset($input['config']['category']) ? $input['config']['category'] : 0,
                'category_show_description' => isset($input['config']['category_show_description']) ? $input['config']['category_show_description'] : 0,
                'category_show_cover' => isset($input['config']['category_show_cover']) ? $input['config']['category_show_cover'] : 0,
                'category_show_banner' => isset($input['config']['category_show_banner']) ? $input['config']['category_show_banner'] : 0,
                'category_show_custom_field' => isset($input['config']['category_show_custom_field']) ? $input['config']['category_show_custom_field'] : 0,
                'category_multiple' => isset($input['config']['category_multiple']) ? $input['config']['category_multiple'] : 0,
                'category_detail' => isset($input['config']['category_detail']) ? $input['config']['category_detail'] : 0,
                'category_paginate' => isset($input['config']['category_paginate']) ? $input['config']['category_paginate'] : 0,
                'category_limit' => isset($input['config']['category_limit']) ? $input['config']['category_limit'] : 0,
                'category_order_by' => isset($input['config']['category_order_by']) ? $input['config']['category_order_by'] : 'position',
                'category_order_type' => isset($input['config']['category_order_type']) ? $input['config']['category_order_type'] : 'ASC',

                'post' => isset($input['config']['post']) ? $input['config']['post'] : 0,
                'post_show_intro' => isset($input['config']['post_show_intro']) ? $input['config']['post_show_intro'] : 0,
                'post_show_content' => isset($input['config']['post_show_content']) ? $input['config']['post_show_content'] : 0,
                'post_show_cover' => isset($input['config']['post_show_cover']) ? $input['config']['post_show_cover'] : 0,
                'post_show_banner' => isset($input['config']['post_show_banner']) ? $input['config']['post_show_banner'] : 0,
                'post_show_custom_field' => isset($input['config']['post_show_custom_field']) ? $input['config']['post_show_custom_field'] : 0,
                'post_selected' => isset($input['config']['post_selected']) ? $input['config']['post_selected'] : 0,
                'post_tags' => isset($input['config']['post_tags']) ? $input['config']['post_tags'] : 0,
                'post_detail' => isset($input['config']['post_detail']) ? $input['config']['post_detail'] : 0,
                'post_paginate' => isset($input['config']['post_paginate']) ? $input['config']['post_paginate'] : 0,
                'post_limit' => isset($input['config']['post_limit']) ? $input['config']['post_limit'] : 0,
                'post_order_by' => isset($input['config']['post_order_by']) ? $input['config']['post_order_by'] : 'created_at',
                'post_order_type' => isset($input['config']['post_order_type']) ? $input['config']['post_order_type'] : 'DESC',
                'post_latest' => isset($input['config']['post_latest']) ? $input['config']['post_latest'] : 0,
                'post_latest_limit' => isset($input['config']['post_latest_limit']) ? $input['config']['post_latest_limit'] : 0,

                'post_media' => isset($input['config']['post_media']) ? $input['config']['post_media'] : 0,
                'post_media_full_action' => isset($input['config']['post_media_full_action']) ? $input['config']['post_media_full_action'] : 0,
                'post_media_paginate' => isset($input['config']['post_media_paginate']) ? $input['config']['post_media_paginate'] : 0,
                'post_media_limit' => isset($input['config']['post_media_limit']) ? $input['config']['post_media_limit'] : 0,
                'post_media_order_by' => isset($input['config']['post_media_order_by']) ? $input['config']['post_media_order_by'] : 0,
                'post_media_order_type' => isset($input['config']['post_media_order_type']) ? $input['config']['post_media_order_type'] : 0,
            ];

            if (isset($input['cf_name'])) {
                $customField = [];
                foreach ($input['cf_name'] as $key => $value) {
                    $customField[$value] = $input['cf_value'][$key];
                }

                $input['custom_fields'] = $customField;
            }

            if (Auth::user()->hasRole('webdev|super') && isset($input['af_name'])) {
                $addonField = [];
                foreach ($input['af_name'] as $key => $value) {
                    $addonField[$key] = [
                        'name' => $value,
                        'type' => $input['af_type'][$key],
                        'value' => $input['af_value'][$key],
                    ];
                }

                $input['addon_fields'] = $addonField;
            }

            return true;
        }

        /**
         * Set Language
         *
         * @param int $sectionId
         * @param array $input
         *
         * @return void
         */
        private function createSection_SetLanguage(int $sectionId, array $input = []): void
        {
            foreach ($this->listLanguage($input['multiple_lang']) as $key => $value) {
                ContentSectionLang::create([
                    'section_id' => $sectionId,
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
    public function updateSection($where, array $input)
    {
        $oldSection = $this->getSection($where);
        if (!$oldSection) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('content.section.name')
            ]);
            return false;
        }

         // validation
        if ($this->createSection_Validate($input) == false)
            return false;

        DB::beginTransaction();

        try {

            $update = $this->persistSectionUpdate($oldSection['id'], $where, $input);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            // set language
            ContentSectionLang::where('section_id', $oldSection['id'])->delete();
            $this->createSection_SetLanguage($oldSection['id'], $input);

            // get model
            $getModel = $this->getSectionModel(['id' => $oldSection['id']]);

            // create index
            $updateIndexUrl = Master::updateUrlAssociate($getModel['indexUrl']['id'], $input['slug']);
            if (!$updateIndexUrl) {
                throw new Exception(Master::error());
            }

            DB::commit();
            return $this->getSection($where);

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\Content\SectionTrait updateSection() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('content.section.name')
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
    public function updateSection_Only($where, array $input)
    {
        $oldSection = $this->getSection($where);
        if (!$oldSection) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('content.section.name')
            ]);
            return false;
        }

        try {

            $update = $this->persistSectionUpdate($oldSection['id'], $where, $input);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            return $this->getSection($where);

        } catch (Exception $e) {

            Log::error('app\Repositories\Content\SectionTrait updateSection_Only() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('content.section.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    private function persistSectionUpdate(int $id, $where, array $input): bool
    {
        unset($input['election_closed_at']);

        $electionFields = ['election_enabled', 'election_status', 'election_starts_at', 'election_ends_at'];
        if (array_intersect($electionFields, array_keys($input)) === []) {
            return (bool) $this->_autoResourceUpdate('updateSection', [$where, $input]);
        }

        return DB::transaction(function () use ($id, $input) {
            // Take the same lock as vote() before checking whether the schedule is still editable.
            $section = ContentSection::whereKey($id)->lockForUpdate()->firstOrFail();
            $fields = $this->_filterAllowField($input, Schema::getColumnListing($section->getTable()));

            return $section->fill($fields)->save();
        });
    }

    /**
     * Update Position Drag
     *
     * @param int|array $where
     * @param int $position
     *
     * @return bool|array|object
     */
    public function updateSection_PositionDrag($where, int $position)
    {
        $oldSection = $this->getSectionModel($where);
        if (!$oldSection) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('content.section.name')
            ]);
            return false;
        }

        try {

            $oldSection->position = $position;
            if (Auth::guard()->check()) {
                $oldSection->updated_by = Auth::user()['id'];
            }
            $oldSection->save();

            return $oldSection;

        } catch (Exception $e) {

            Log::error('app\Repositories\Content\SectionTrait updateSection_PositionDrag() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('content.section.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Reset Position
     *
     * @return bool
     */
    public function updateSection_ResetPosition(): bool
    {
        try {

            $sections = ContentSection::all();
            foreach ($sections as $key => $value) {
                    $position = ($key+1);
                    $value->update([
                        'position' => $position
                    ]);
            }

            return true;

        } catch (Exception $e) {

            Log::error('app\Repositories\Content\SectionTrait updateSection_ResetPosition() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('content.section.name')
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
    public function updateSection_Position($where, int $position)
    {
        $oldSection = $this->getSectionModel($where);
        if (!$oldSection) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('content.section.name')
            ]);
            return false;
        }

        try {

            if ($position >= 1) {

                ContentSection::where('position', $position)
                    ->update([
                        'position' => $oldSection['position'],
                    ]);

                $oldSection->position = $position;
                if (Auth::guard()->check()) {
                    $oldSection->updated_by = Auth::user()['id'];
                }
                $oldSection->save();

                return $oldSection;

            } else {
                $this->error =  __('alert.text.update_failed', [
                    'attribute' => __('content.section.name')
                ]);
                return false;
            }

        } catch (Exception $e) {

            Log::error('app\Repositories\Content\SectionTrait updateSection_Position() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('content.section.name')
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
    public function updateSection_recordHits($where): void
    {
        $section = $this->getSectionModel($where);

        if (empty(Session::get('contentSectionHits-'.$section['id']))) {
            Session::put('contentSectionHits-'.$section['id'], $section['id']);
            $section->hits = ($section['hits']+1);
            $section->timestamps = false;
            $section->save();
        }
    }

    /**
     * Force Delete
     *
     * @param int|array $where
     *
     * @return bool
     */
    public function forceDeleteSection($where): bool
    {
        $oldSection = ContentSection::withTrashed()->firstWhere($where);
        if (!$oldSection) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('content.section.name')
            ]);
            return false;
        }

        try {

            if ($oldSection['locked'] || $oldSection->categories()->count() > 0 || $oldSection->posts()->count() > 0) {
                $this->error = __('alert.text.delete_failed_used', [
                    'attribute' => __('content.section.name')
                ]);
                return false;
            }

            $oldSection->langs()->delete();
            $oldSection->menu()->forceDelete();
            $oldSection->widgets()->forceDelete();
            $oldSection->indexUrl()->forceDelete();
            $oldSection->forceDelete();

            return true;

        } catch (Exception $e) {
            Log::error('app\Repositories\Content\SectionTrait forceDeleteSection() : '.$e);

            $this->error = __('alert.text.delete_failed', [
                'attribute' => __('content.section.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }
}
