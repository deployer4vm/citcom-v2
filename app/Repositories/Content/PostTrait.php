<?php

namespace App\Repositories\Content;

use App\Facades\Master;
use App\Models\Content\ContentPost;
use App\Models\Content\ContentPostLang;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

trait PostTrait
{
    /**
     * List
     *
     * @param array $filter
     * @param int $limit
     * @param bool $withPaginate
     * @param array $orderBy
     */
    public function listPost(
        array $filter,
        int $limit = 10,
        bool $withPaginate = true,
        array $orderBy = []
    ) {
        if (!isset($filter['with']))
            $filter['with'] = [];

        $this->autoResource['Post'] = ContentPost::with($filter['with']);

        if (!empty($filter['q'])) {
            $filter['searchField'] = $this->autoResourceSearchField['Post'];
            $this->autoResource['Post'] = $this->autoResource['Post']
                ->where(function ($m) use ($filter) {
                    $m = $this->_searchString($m, $filter['q'], $filter['searchField']);
                    $m = $m->orWhereHas('langs', function ($m2) use ($filter) {
                        $m2->where('lang', config('cmsConfig.system.language.default'))
                            ->whereAny(['title', 'intro', 'content'], 'LIKE', '%' . $filter['q'] . '%');
                    });
                });

            unset($filter['q']);
        }

        if (isset($filter['category_id']) && $filter['category_id']) {
            $this->autoResource['Post'] = $this->autoResource['Post']->where('category_id', 'LIKE', '%,' . $filter['category_id'] . ',%');
        }

        if (isset($filter['tags'])) {
            $this->autoResource['Post'] = $this->autoResource['Post']->whereHas('tags', function ($m) use ($filter) {
                $m->whereHas('tag', function ($m) use ($filter) {
                    $m->where('slug', $filter['tags']);
                });
            });
        }

        if (($positionKey = array_search("position_category", array_column($orderBy, 0))) !== false) {
            // Replace "position_category" with "position"
            $orderBy[$positionKey][0] = "position";

            // Add ['category_id', 'asc'] to the end
            $orderBy[] = ['category_id', 'asc'];

            // Swap the modified element with the last element
            $temp = $orderBy[$positionKey];
            $orderBy[$positionKey] = $orderBy[count($orderBy) - 1];
            $orderBy[count($orderBy) - 1] = $temp;
        }


        $return = $this->_list(
            $this->autoResource['Post'],
            $filter,
            $limit,
            $withPaginate,
            $orderBy
        );

        $this->autoResource['Post'] = ContentPost::class;

        return $return;
    }

    /**
     * Get Model
     *
     * @param int|array $where
     *
     * @return mixed
     */
    public function getPostModel($where)
    {
        $query = ContentPost::query();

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
    public function createPost(array $input = [])
    {
        // validation
        if ($this->createPost_Validate($input) == false)
            return false;

        // cek slug
        $checkSlug = $this->postExists([['slug', $input['slug']]]);
        if ($checkSlug) {
            $this->error = __('validation.unique', [
                'attribute' => __('content.post.data.slug')
            ]);
            return false;
        }

        // check approval
        $cfgApproval = config('cmsConfig.module.content.approval.post');
        if ($cfgApproval['active'] && Auth::user()->hasRole($cfgApproval['role'])) {
            $input['approval'] = 2;
        }

        $section = $this->getSection($input['section_id']);
        if (!$section) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('content.section.name')
            ]);
            return false;
        }

        DB::beginTransaction();

        try {
            $position = ContentPost::where('section_id', $input['section_id']);

            if ($section['config']['post_order_by'] == 'position_category') {
                $position = $position->where('category_id', $input['category_id']);
            }

            $input['position'] = $position->max('position') + 1;

            $create = $this->_autoResourceCreate('createPost', [$input]);
            if ($create == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            // set language
            $this->createPost_SetLanguage($create['id'], $input);

            // get model
            $getModel = $this->getPostModel(['id' => $create['id']]);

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

            Log::error('app\Repositories\Content\PostTrait createPost() : ' . $e);

            $this->error = __('alert.text.create_failed', [
                'attribute' => __('content.post.name')
            ]) . ' : ' . $e->getMessage();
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
    private function createPost_Validate(&$input): bool
    {
        if (isset($input['slug'])) {
            $input['slug'] = Str::slug(strip_tags($input['slug']));
        }

        if (isset($input['category_id']) && is_array($input['category_id'])) {
            $input['category_id'] = ',' . implode(",", $input['category_id']) . ',';
        }

        if (isset($input['cover'])) {
            if (Auth::user()->hasRole('member')) {
                $cover = $input['cover']['file'] ?? null;

                if ($cover) {
                    $originalFileName = $cover->getClientOriginalName();
                    $filePath = 'public/filemanager/Berita/' . $originalFileName;

                    if (Storage::exists($filePath)) {
                        $fileName = Str::random(3) . '-' . $originalFileName;
                    } else {
                        $fileName = $originalFileName;
                    }

                    if (isset($input['old_cover'])) {
                        Storage::delete('public/' . $input['old_cover']);
                    }

                    Storage::put(
                        'public/filemanager/Berita/' . $fileName,
                        file_get_contents($cover->getRealPath())
                    );

                    $filePath = 'filemanager/Berita/' . $fileName;
                } else {
                    $filePath = $input['old_cover'] ?? null;
                }

                $input['cover'] = [
                    'filepath' => $filePath,
                    'title' => $input['cover']['title'] ?? null,
                    'alt' => $input['cover']['alt'] ?? null,
                ];
            } else {
                // Handle cases for non-member roles
                $filePath = Str::replace(url('/storage'), '', $input['cover']['file'] ?? '');

                $input['cover'] = [
                    'filepath' => $filePath,
                    'title' => $input['cover']['title'] ?? null,
                    'alt' => $input['cover']['alt'] ?? null,
                ];
            }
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
            'show_cover' => isset($input['config']['show_cover']) ? $input['config']['show_cover'] : 0,
            'show_banner' => isset($input['config']['show_banner']) ? $input['config']['show_banner'] : 0,
            'show_custom_field' => isset($input['config']['show_custom_field']) ? $input['config']['show_custom_field'] : 0,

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

        if (isset($input['section_id'])) {
            $section = $this->getSection($input['section_id']);
            if ($section['addon_fields']) {
                $addonField = null;
                foreach ($section['addon_fields'] as $key => $value) {
                    if (isset($input['af_' . $value['name']])) {
                        if ($value['type'] == 'checkbox') {
                            $addonField[$value['name']] = $input['af_' . $value['name']];
                        } else {
                            $addonField[$value['name']] = Str::replace('"', '', $input['af_' . $value['name']]);
                        }
                    }
                }

                $input['addon_fields'] = $addonField;
            }
        }

        return true;
    }

    /**
     * Set Language
     *
     * @param int $postId
     * @param array $input
     *
     * @return void
     */
    private function createPost_SetLanguage(int $postId, array $input = []): void
    {
        foreach ($this->listLanguage($input['multiple_lang']) as $key => $value) {
            ContentPostLang::create([
                'post_id' => $postId,
                'lang' => $key,
                'title' => $input['title_' . $key],
                'intro' => $input['intro_' . $key],
                'content' => $input['content_' . $key]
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
    public function updatePost($where, array $input)
    {
        $oldPost = $this->getPost($where);
        if (!$oldPost) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('content.post.name')
            ]);
            return false;
        }

        // cek slug
        $checkSlug = $this->postExists([['slug', $input['slug']]]);
        if ($input['slug'] != $oldPost['slug'] && $checkSlug) {
            $this->error = __('validation.unique', [
                'attribute' => __('content.post.data.slug')
            ]);
            return false;
        }

        // validation
        if ($this->createPost_Validate($input) == false)
            return false;

        $section = $this->getSection($input['section_id']);
        if (!$section) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('content.section.name')
            ]);
            return false;
        }

        DB::beginTransaction();

        try {
            if (
                $section['config']['post_order_by'] == 'position_category'
                && $oldPost['category_id'] != $input['category_id']
            ) {
                $position = ContentPost::where('section_id', $input['section_id'])
                    ->where('category_id', $input['category_id'])
                    ->max('position') + 1;

                $input['position'] = $position;
            }

            $update = $this->_autoResourceUpdate('updatePost', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            // set language
            ContentPostLang::where('post_id', $oldPost['id'])->delete();
            $this->createPost_SetLanguage($oldPost['id'], $input);

            // get model
            $getModel = $this->getPostModel(['id' => $oldPost['id']]);

            // create tags
            if (isset($input['tags'])) {
                $createTags = Master::associateTags($input['tags'], $getModel);
                if (!$createTags) {
                    $this->error = Master::error();
                    return false;
                }
            }

            // update position if category changed
            if (
                $section['config']['post_order_by'] == 'position_category'
                && $oldPost['category_id'] != $input['category_id']
            ) {
                $this->updatePost_FixPosition($oldPost['section_id']);
            }

            DB::commit();
            return $this->getPost($where);

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\Content\PostTrait updatePost() : ' . $e);

            $this->error = __('alert.text.update_failed', [
                'attribute' => __('content.post.name')
            ]) . ' : ' . $e->getMessage();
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
    public function updatePost_Only($where, array $input)
    {
        $oldPost = $this->getPost($where);
        if (!$oldPost) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('content.post.name')
            ]);
            return false;
        }

        try {

            $update = $this->_autoResourceUpdate('updatePost', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            return $this->getPost($where);

        } catch (Exception $e) {

            Log::error('app\Repositories\Content\PostTrait updatePost_Only() : ' . $e);

            $this->error = __('alert.text.update_failed', [
                'attribute' => __('content.post.name')
            ]) . ' : ' . $e->getMessage();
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
    public function updatePost_PositionDrag($where, int $position)
    {
        $oldPost = $this->getPostModel($where);
        if (!$oldPost) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('content.post.name')
            ]);
            return false;
        }

        try {

            $oldPost->position = $position;
            if (Auth::guard()->check()) {
                $oldPost->updated_by = Auth::user()['id'];
            }
            $oldPost->save();

            return $oldPost;

        } catch (Exception $e) {

            Log::error('app\Repositories\Content\PostTrait updatePost_PositionDrag() : ' . $e);

            $this->error = __('alert.text.update_failed', [
                'attribute' => __('content.post.name')
            ]) . ' : ' . $e->getMessage();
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
    public function updatePost_ResetPosition(int $sectionId): bool
    {
        try {
            $section = $this->getSection($sectionId);
            if (!$section) {
                $this->error = __('global.data.not_found', [
                    'attribute' => __('content.section.name')
                ]);
                return false;
            }

            $posts = ContentPost::where('section_id', $sectionId)->get();

            if ($section['config']['post_order_by'] == 'position_category') {
                $postsByCategory = $posts->groupBy('category_id');

                foreach ($postsByCategory as $categoryPosts) {
                    foreach ($categoryPosts as $index => $post) {
                        $post->update(['position' => $index + 1]);
                    }
                }
            } else {
                foreach ($posts as $key => $value) {
                    $position = ($key + 1);
                    $value->update([
                        'position' => $position
                    ]);
                }
            }

            return true;

        } catch (Exception $e) {

            Log::error('app\Repositories\Content\PostTrait updatePost_ResetPosition() : ' . $e);

            $this->error = __('alert.text.update_failed', [
                'attribute' => __('content.post.name')
            ]) . ' : ' . $e->getMessage();
            return false;
        }
    }

    public function updatePost_FixPosition(int $sectionId): bool
    {
        try {
            $section = $this->getSection($sectionId);
            if (!$section) {
                $this->error = __('global.data.not_found', [
                    'attribute' => __('content.section.name')
                ]);
                return false;
            }

            $posts = ContentPost::where('section_id', $sectionId);

            if ($section['config']['post_order_by'] == 'position_category') {
                $posts = $posts->orderBy('category_id')->orderBy('position');

                $postsByCategory = $posts->groupBy('category_id');

                foreach ($postsByCategory as $categoryPosts) {
                    foreach ($categoryPosts as $index => $post) {
                        $post->update(['position' => $index + 1]);
                    }
                }
            } else {
                $posts = $posts->orderBy('position')->get();

                foreach ($posts as $key => $value) {
                    $position = ($key + 1);
                    $value->update([
                        'position' => $position
                    ]);
                }
            }

            return true;

        } catch (Exception $e) {

            Log::error('app\Repositories\Content\PostTrait updatePost_ResetPosition() : ' . $e);

            $this->error = __('alert.text.update_failed', [
                'attribute' => __('content.post.name')
            ]) . ' : ' . $e->getMessage();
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
    public function updatePost_Position($where, int $position)
    {
        $oldPost = $this->getPostModel($where);
        if (!$oldPost) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('content.post.name')
            ]);
            return false;
        }

        $section = $this->getSection($oldPost['section_id']);
        if (!$section) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('content.section.name')
            ]);
            return false;
        }

        try {

            if ($position >= 1) {

                $contentPost = ContentPost::where('section_id', $oldPost['section_id']);

                if ($section['config']['post_order_by'] == 'position_category') {
                    $contentPost = $contentPost->where('category_id', $oldPost['category_id']);
                }

                $contentPost->where('position', $position)
                    ->update([
                        'position' => $oldPost['position'],
                    ]);

                $oldPost->position = $position;
                if (Auth::guard()->check()) {
                    $oldPost->updated_by = Auth::user()['id'];
                }
                $oldPost->save();

                return $oldPost;

            } else {
                $this->error = __('alert.text.update_failed', [
                    'attribute' => __('content.post.name')
                ]);
                return false;
            }

        } catch (Exception $e) {

            Log::error('app\Repositories\Content\PostTrait updatePost_Position() : ' . $e);

            $this->error = __('alert.text.update_failed', [
                'attribute' => __('content.post.name')
            ]) . ' : ' . $e->getMessage();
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
    public function updatePost_recordHits($where): void
    {
        $post = $this->getPostModel($where);

        if (empty(Session::get('ContentPostHits-' . $post['id']))) {
            Session::put('ContentPostHits-' . $post['id'], $post['id']);
            $post->hits = ($post['hits'] + 1);
            $post->timestamps = false;
            $post->save();
        }
    }

    /**
     * Force Delete
     *
     * @param int|array $where
     *
     * @return bool
     */
    public function forceDeletePost($where): bool
    {
        $oldPost = ContentPost::withTrashed()->firstWhere($where);
        if (!$oldPost) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('content.post.name')
            ]);
            return false;
        }

        try {

            if (\App\MainCms\Models\ContentVote::where('section_id', $oldPost['section_id'])->exists()) {
                $this->error = __('election.candidate_locked');
                return false;
            }

            if ($oldPost['locked'] || $oldPost->media()->count() > 0) {
                $this->error = __('alert.text.delete_failed_used', [
                    'attribute' => __('content.post.name')
                ]);
                return false;
            }

            $oldPost->langs()->delete();
            $oldPost->menu()->forceDelete();
            $oldPost->forceDelete();

            return true;

        } catch (Exception $e) {
            Log::error('app\Repositories\Content\PostTrait forceDeletePost() : ' . $e);

            $this->error = __('alert.text.delete_failed', [
                'attribute' => __('content.post.name')
            ]) . ' : ' . $e->getMessage();
            return false;
        }
    }
}
