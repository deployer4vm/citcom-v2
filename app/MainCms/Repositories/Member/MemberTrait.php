<?php

namespace App\MainCms\Repositories\Member;

use App\Facades\User\User;
use App\MainCms\Models\Member\Member;
use App\MainCms\Models\Member\MemberLang;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Pagination\LengthAwarePaginator;

trait MemberTrait
{
    /**
     * List
     *
     * @param array $filter
     * @param int $limit
     * @param bool $withPaginate
     * @param array $orderBy
     */
    public function listMember(
        array $filter,
        int $limit = 10,
        bool $withPaginate = true,
        array $orderBy = []
    ) {
        if (!isset($filter['with'])) {
            $filter['with'] = [];
        }

        $this->autoResource['Member'] = Member::with($filter['with']);

        if (!empty($filter['q'])) {
            $filter['s'] = explode(" ", $filter['q']);

            $filter['searchField'] = $this->autoResourceSearchField['Member'];
            $this->autoResource['Member'] = $this->autoResource['Member']
                ->where(function ($m) use ($filter) {
                    $m = $this->_searchString($m, $filter['q'], $filter['searchField']);
                    // $m = $m->orWhereHas('langs', function ($m2) use ($filter) {
                    //     $m2->where('lang', config('cmsConfig.system.language.default'))
                    //         ->whereAny(['company_name'], 'LIKE', '%' . $filter['q'] . '%');
                    // });
                })->orWhereHas('media', function ($m2) use ($filter) {
                    $m2->whereHas('langs', function ($m3) use ($filter) {
                        foreach ($filter['s'] as $term) {
                            $m3->where('title', 'LIKE', '%' . $term . '%')
                                ->orWhere('category', 'LIKE', '%' . $term . '%')
                                ->orWhere('description', 'LIKE', '%' . $term . '%');
                        }
                    });
                });

            unset($filter['q']);
            unset($filter['s']);
        }

        if (isset($filter['category_id']) && $filter['category_id']) {
            $categories = is_array($filter['category_id']) ? $filter['category_id'] : explode(",", $filter['category_id']);
            $this->autoResource['Member'] = $this->autoResource['Member']->where(function ($query) use ($categories) {
                foreach ($categories as $category) {
                    $query->orWhere('category_id', 'LIKE', '%,' . $category . ',%')
                        ->orWhere('category_id', 'LIKE', $category . ',%')
                        ->orWhere('category_id', 'LIKE', '%,' . $category)
                        ->orWhere('category_id', 'LIKE', $category);
                }
            });
        }

        if (isset($filter['industry_id']) && $filter['industry_id']) {
            $industries = is_array($filter['industry_id']) ? $filter['industry_id'] : explode(",", $filter['industry_id']);
            $this->autoResource['Member'] = $this->autoResource['Member']->where(function ($query) use ($industries) {
                foreach ($industries as $industry) {
                    $query->orWhere('industry_id', 'LIKE', '%,' . $industry . ',%')
                        ->orWhere('industry_id', 'LIKE', $industry . ',%')
                        ->orWhere('industry_id', 'LIKE', '%,' . $industry)
                        ->orWhere('industry_id', 'LIKE', $industry);
                }
            });
        }

        if (isset($filter['province_id']) && $filter['province_id']) {
            $provinces = explode(",", $filter['province_id']);
            $this->autoResource['Member'] = $this->autoResource['Member']->where(function ($query) use ($provinces) {
                foreach ($provinces as $province) {
                    $query->orWhere('province_id', 'LIKE', '%,' . $province . ',%')
                        ->orWhere('province_id', 'LIKE', $province . ',%')
                        ->orWhere('province_id', 'LIKE', '%,' . $province)
                        ->orWhere('province_id', 'LIKE', $province);
                }
            });
        }

        if (isset($filter['city_id']) && $filter['city_id']) {
            $cities = explode(",", $filter['city_id']);
            $this->autoResource['Member'] = $this->autoResource['Member']->where(function ($query) use ($cities) {
                foreach ($cities as $city) {
                    $query->orWhere('province_id', 'LIKE', '%,' . $city . ',%')
                        ->orWhere('city_id', 'LIKE', $city . ',%')
                        ->orWhere('city_id', 'LIKE', '%,' . $city)
                        ->orWhere('city_id', 'LIKE', $city);
                }
            });
        }

        if (isset($filter['stack_id']) && $filter['stack_id']) {
            $stacks = is_array($filter['stack_id']) ? $filter['stack_id'] : explode(",", $filter['stack_id']);
            $this->autoResource['Member'] = $this->autoResource['Member']->where(function ($query) use ($stacks) {
                foreach ($stacks as $stack) {
                    $query->orWhere('stack_id', 'LIKE', '%,' . $stack . ',%')
                        ->orWhere('stack_id', 'LIKE', $stack . ',%')
                        ->orWhere('stack_id', 'LIKE', '%,' . $stack)
                        ->orWhere('stack_id', 'LIKE', $stack);
                }
            });
        }

        if (isset($filter['user_id']) && $filter['user_id']) {
            $this->autoResource['Member'] = $this->autoResource['Member']->where('user_id', $filter['user_id']);
        }

        $return = $this->_list(
            $this->autoResource['Member'],
            $filter,
            $limit,
            $withPaginate,
            $orderBy
        );

        $this->autoResource['Member'] = Member::class;

        return $return;
    }

    public function listRandMember(array $filter, $limit = 10)
    {
        $query = Member::query();

        if (!empty($filter['with'])) {
            $query->with($filter['with']);
        }

        if (!empty($filter['q'])) {
            $searchTerms = explode(" ", $filter['q']);
            $searchField = $this->autoResourceSearchField['Member'];

            $query->where(function ($q) use ($searchTerms, $searchField) {
                $this->_searchString($q, implode(" ", $searchTerms), $searchField);
            })->orWhereHas('media', function ($q) use ($searchTerms) {
                $q->whereHas('langs', function ($q) use ($searchTerms) {
                    foreach ($searchTerms as $term) {
                        $q->where('title', 'LIKE', "%{$term}%")
                            ->orWhere('category', 'LIKE', "%{$term}%")
                            ->orWhere('description', 'LIKE', "%{$term}%");
                    }
                });
            });

            unset($filter['q']);
        }

        foreach (['category_id', 'industry_id', 'province_id', 'city_id', 'stack_id'] as $field) {
            if (isset($filter[$field])) {
                $values = is_array($filter[$field]) ? $filter[$field] : explode(",", $filter[$field]);
                $query->where(function ($q) use ($field, $values) {
                    foreach ($values as $value) {
                        $q->orWhere($field, 'LIKE', "%{$value}%");
                    }
                });
            }
        }

        if (isset($filter['approval'])) {
            $query->where('approval', $filter['approval']);
        }

        if (!empty($filter['rand'])) {
            $page = $filter['page'] ?? 1;
            $offset = ($page - 1) * $limit;
            $paginatedIds = array_slice($filter['rand'], $offset, $limit);

            $query->whereIn('id', $paginatedIds);
        }

        return $query->orderBy('position', 'asc')->get();
    }


    /**
     * Get Model
     *
     * @param int|array $where
     *
     * @return mixed
     */
    public function getMemberModel($where)
    {
        $query = Member::query();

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
    public function createMember(array $input = [])
    {
        // validation
        if ($this->createMember_Validate($input) == false) {
            return false;
        }

        // cek slug
        $checkSlug = $this->MemberExists([['slug', $input['slug']]]);
        if ($checkSlug) {
            $this->error = __('validation.unique', [
                'attribute' => __('member.data.slug'),
            ]);
            return false;
        }

        // check approval
        $cfgApproval = config('cmsConfig.module.member.approval.member');
        if ($cfgApproval['active'] && Auth::user()->hasRole($cfgApproval['role'])) {
            $input['approval'] = 0;
        }

        DB::beginTransaction();

        try {

            $position = Member::max('position') + 1;
            $input['position'] = $position;

            if (!isset($input['user_id'])) {
                $user = User::createUser([
                    'name' => $input['c_level_name'],
                    'email' => $input['c_level_email'],
                    'username' => $input['username'],
                    'password' => $input['password'],
                    'roles' => 'member',
                ]);

                $input['user_id'] = isset($input['user_id']) ? $input['user_id'] : $user['id'];
            }

            $create = $this->_autoResourceCreate('createMember', [$input]);
            if ($create == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            // set language
            $this->createMember_SetLanguage($create['id'], $input);

            DB::commit();
            return $create;

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\MainCms\Repositories\Member\MemberTrait createMember() : ' . $e);

            $this->error = __('alert.text.create_failed', [
                'attribute' => __('member.name'),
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
    private function createMember_Validate(&$input): bool
    {
        if (isset($input['slug'])) {
            $input['slug'] = Str::slug(strip_tags($input['slug']));
        }

        if (isset($input['category_id']) && is_array($input['category_id'])) {
            $input['category_id'] = ',' . implode(",", $input['category_id']) . ',';
        }

        if (isset($input['industry_id']) && is_array($input['industry_id'])) {
            $input['industry_id'] = ',' . implode(",", $input['industry_id']) . ',';
        }

        if (isset($input['stack_id']) && is_array($input['stack_id'])) {
            $input['stack_id'] = ',' . implode(",", $input['stack_id']) . ',';
        }

        if (isset($input['cover'])) {
            $cover = $input['cover']['file'] ?? null;
            if ($cover) {
                $fileCover = $cover->getClientOriginalName();
                if (file_exists(storage_path('app/public/member/' . $fileCover))) {
                    $fileCover = str()->random(3) . '-' . $cover->getClientOriginalName();
                }

                if (isset($input['old_cover'])) {
                    Storage::delete(config('cmsConfig.system.file.member.path') . '/' . $input['old_cover']);
                }

                Storage::put(
                    config('cmsConfig.system.file.member.path') . '/' . $fileCover,
                    file_get_contents($cover)
                );
            }

            $input['cover'] = [
                'filepath' => $cover ? $fileCover : ($input['old_cover'] ?? null),
                'title' => $input['cover']['title'] ?? null,
                'alt' => $input['cover']['alt'] ?? null,
            ];
        }

        if (isset($input['banner'])) {
            $file = $input['banner']['file'] ?? null;
            if ($file) {
                $fileName = $file->getClientOriginalName();
                if (file_exists(storage_path('app/public/member/' . $fileName))) {
                    $fileName = str()->random(3) . '-' . $file->getClientOriginalName();
                }

                if (isset($input['old_banner'])) {
                    Storage::delete(config('cmsConfig.system.file.member.path') . '/' . $input['old_banner']);
                }

                Storage::put(
                    config('cmsConfig.system.file.member.path') . '/' . $fileName,
                    file_get_contents($file)
                );
            }

            $input['banner'] = [
                'filepath' => $file ? $fileName : ($input['old_banner'] ?? null),
                'title' => $input['banner']['title'] ?? null,
                'alt' => $input['banner']['alt'] ?? null,
            ];
        }

        if (isset($input['file_compro'])) {
            $file = $input['file_compro'] ?? null;

            if ($file) {

                // if ($file->getClientOriginalExtension() != 'pdf') {
                //     $this->error = __('validation.mimes', [
                //         'attribute' => __('member.data.field_name.file_compro'),
                //         'values' => 'PDF'
                //     ]);
                //     return false;
                // }

                // $maxFileSize = 5120 * 1024;
                // if ($file->getSize() > $maxFileSize) {
                //     $this->error = __('validation.max.file', [
                //         'attribute' => __('member.data.field_name.file_compro'),
                //         'max' => $maxFileSize,
                //     ]);
                //     return false;
                // }

                $fileName = $file->getClientOriginalName();

                if (file_exists(storage_path('app/public/member/' . $fileName))) {
                    $fileName = str()->random(3) . '-' . $fileName;
                }
            }

            if (isset($input['old_file'])) {
                Storage::delete(config('cmsConfig.system.file.member.path') . '/' . $input['old_file']);
            }

            // Store the file
            Storage::put(
                config('cmsConfig.system.file.member.path') . '/' . $fileName,
                file_get_contents($file)
            );

            $input['file_compro'] = $fileName ?? null;
        }

        $input['config'] = [
            //default

            'show_industry' => isset($input['config']['show_industry']) ? $input['config']['show_industry'] : 0,
            'show_intro' => isset($input['config']['show_intro']) ? $input['config']['show_intro'] : 0,
            'show_description' => isset($input['config']['show_description']) ? $input['config']['show_description'] : 0,
            'show_province' => isset($input['config']['show_province']) ? $input['config']['show_province'] : 0,
            'show_city' => isset($input['config']['show_city']) ? $input['config']['show_city'] : 0,
            'show_company_address' => isset($input['config']['show_company_address']) ? $input['config']['show_company_address'] : 0,
            'show_company_website' => isset($input['config']['show_company_website']) ? $input['config']['show_company_website'] : 0,
            'show_company_phone' => isset($input['config']['show_company_phone']) ? $input['config']['show_company_phone'] : 0,
            'show_company_email' => isset($input['config']['show_company_email']) ? $input['config']['show_company_email'] : 0,
            'show_year_start' => isset($input['config']['show_year_start']) ? $input['config']['show_year_start'] : 0,
            'show_number_of_employees' => isset($input['config']['show_number_of_employees']) ? $input['config']['show_number_of_employees'] : 0,
            'show_c_level_person' => isset($input['config']['show_c_level_person']) ? $input['config']['show_c_level_person'] : 0,

            'show_company_category' => isset($input['config']['show_company_category']) ? $input['config']['show_company_category'] : 0,
            'show_company_stack' => isset($input['config']['show_company_stack']) ? $input['config']['show_company_stack'] : 0,
            'show_url_compro' => isset($input['config']['show_url_compro']) ? $input['config']['show_url_compro'] : 0,
            'show_file_compro' => isset($input['config']['show_file_compro']) ? $input['config']['show_file_compro'] : 0,
            'show_social_media' => isset($input['config']['show_social_media']) ? $input['config']['show_social_media'] : 0,
            'show_product' => isset($input['config']['show_product']) ? $input['config']['show_product'] : 0,
            'show_portofolio' => isset($input['config']['show_portofolio']) ? $input['config']['show_portofolio'] : 0,

            'show_cover' => isset($input['config']['show_cover']) ? $input['config']['show_cover'] : 1,
            'show_banner' => isset($input['config']['show_banner']) ? $input['config']['show_banner'] : 1,
            'show_custom_field' => isset($input['config']['show_custom_field']) ? $input['config']['show_custom_field'] : 0,

            //media
            'media' => isset($input['config']['media']) ? $input['config']['media'] : 1,
            'media_full_action' => isset($input['config']['media_full_action']) ? $input['config']['media_full_action'] : 1,
            'media_paginate' => isset($input['config']['media_paginate']) ? $input['config']['media_paginate'] : 0,
            'media_limit' => isset($input['config']['media_limit']) ? $input['config']['media_limit'] : 0,
            'media_order_by' => isset($input['config']['media_order_by']) ? $input['config']['media_order_by'] : "position",
            'media_order_type' => isset($input['config']['media_order_type']) ? $input['config']['media_order_type'] : "asc",
        ];

        if (isset($input['cf_name'])) {
            $customField = [];
            foreach ($input['cf_name'] as $key => $value) {
                $customField[$value] = $input['cf_value'][$key];
            }

            $input['custom_fields'] = $customField;
        }

        if (isset($input['c_level_others'])) {
            $objects = [];
            foreach ($input['c_level_others'] as $val) {
                $objects[] = (object) $val;
            }

            $input['c_level_others'] = json_encode($objects);
        }

        return true;
    }

    /**
     * Set Language
     *
     * @param int $memberId
     * @param array $input
     *
     * @return void
     */
    private function createMember_SetLanguage(int $memberId, array $input = []): void
    {
        foreach ($this->listLanguage($input['multiple_lang']) as $key => $value) {
            MemberLang::create([
                'member_id' => $memberId,
                'lang' => $key,
                'intro' => $input['intro_' . $key],
                'description' => $input['description_' . $key],
                'it_training' => $input['it_training_' . $key],
                'it_hardware_procurement' => $input['it_hardware_procurement_' . $key],
                'reasons' => $input['reasons_' . $key],
                'expectations' => $input['expectations_' . $key],
                'contributions' => $input['contributions_' . $key],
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
    public function updateMember($where, array $input)
    {
        $oldMember = $this->getMember($where);
        if (!$oldMember) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('member.name'),
            ]);
            return false;
        }

        // cek slug
        $checkSlug = $this->MemberExists([['slug', $input['slug']]]);
        if ($input['slug'] != $oldMember['slug'] && $checkSlug) {
            $this->error = __('validation.unique', [
                'attribute' => __('member.data.slug'),
            ]);
            return false;
        }

        // validation
        if ($this->createMember_Validate($input) == false) {
            return false;
        }

        DB::beginTransaction();

        try {
            $update = $this->_autoResourceUpdate('updateMember', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            // set language
            MemberLang::where('member_id', $oldMember['id'])->delete();
            $this->createMember_SetLanguage($oldMember['id'], $input);

            DB::commit();
            return $this->getMember($where);

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\MainCms\Repositories\Member\MemberTrait updateMember() : ' . $e);

            $this->error = __('alert.text.update_failed', [
                'attribute' => __('member.name'),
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
    public function updateMember_Only($where, array $input)
    {
        $oldMember = $this->getMember($where);
        if (!$oldMember) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('member.name'),
            ]);
            return false;
        }

        try {

            $update = $this->_autoResourceUpdate('updateMember', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            return $this->getMember($where);

        } catch (Exception $e) {

            Log::error('app\MainCms\Repositories\Member\MemberTrait updateMember_Only() : ' . $e);

            $this->error = __('alert.text.update_failed', [
                'attribute' => __('member.name'),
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
    public function updateMember_PositionDrag($where, int $position)
    {
        $oldMember = $this->getMemberModel($where);
        if (!$oldMember) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('member.name'),
            ]);
            return false;
        }

        try {

            $oldMember->position = $position;
            if (Auth::guard()->check()) {
                $oldMember->updated_by = Auth::user()['id'];
            }
            $oldMember->save();

            return $oldMember;

        } catch (Exception $e) {

            Log::error('app\MainCms\Repositories\Member\MemberTrait updateMember_PositionDrag() : ' . $e);

            $this->error = __('alert.text.update_failed', [
                'attribute' => __('member.name'),
            ]) . ' : ' . $e->getMessage();
            return false;
        }
    }

    /**
     * Reset Position
     *
     *
     * @return bool
     */
    public function updateMember_ResetPosition(): bool
    {
        try {

            $members = Member::get();
            foreach ($members as $key => $value) {
                $position = ($key + 1);
                $value->update([
                    'position' => $position,
                ]);
            }

            return true;

        } catch (Exception $e) {

            Log::error('app\MainCms\Repositories\Member\MemberTrait updateMember_ResetPosition() : ' . $e);

            $this->error = __('alert.text.update_failed', [
                'attribute' => __('member.name'),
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
    public function updateMember_Position($where, int $position)
    {
        $oldMember = $this->getMemberModel($where);
        if (!$oldMember) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('member.name'),
            ]);
            return false;
        }

        try {

            if ($position >= 1) {

                Member::where('position', $position)
                    ->update([
                        'position' => $oldMember['position'],
                    ]);

                $oldMember->position = $position;
                if (Auth::guard()->check()) {
                    $oldMember->updated_by = Auth::user()['id'];
                }
                $oldMember->save();

                return $oldMember;

            } else {
                $this->error = __('alert.text.update_failed', [
                    'attribute' => __('member.name'),
                ]);
                return false;
            }

        } catch (Exception $e) {

            Log::error('app\MainCms\Repositories\Member\MemberTrait updateMember_Position() : ' . $e);

            $this->error = __('alert.text.update_failed', [
                'attribute' => __('member.name'),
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
    public function updateMember_recordHits($where): void
    {
        $Member = $this->getMemberModel($where);

        if (empty(Session::get('MemberHits-' . $Member['id']))) {
            Session::put('MemberHits-' . $Member['id'], $Member['id']);
            $Member->hits = ($Member['hits'] + 1);
            $Member->timestamps = false;
            $Member->save();
        }
    }

    /**
     * Force Delete
     *
     * @param int|array $where
     *
     * @return bool
     */
    public function forceDeleteMember($where): bool
    {
        $oldMember = Member::withTrashed()->firstWhere($where);
        if (!$oldMember) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('member.name'),
            ]);
            return false;
        }

        try {

            if ($oldMember['locked']) {
                $this->error = __('alert.text.delete_failed_used', [
                    'attribute' => __('member.name'),
                ]);
                return false;
            }
            $oldMember->langs()->delete();
            $oldMember->user()->forceDelete();
            $oldMember->media()->forceDelete();
            $oldMember->menu()->forceDelete();
            $oldMember->widgets()->forceDelete();
            $oldMember->forceDelete();

            return true;

        } catch (Exception $e) {
            Log::error('app\MainCms\Repositories\Member\MemberTrait forceDeleteMember() : ' . $e);

            $this->error = __('alert.text.delete_failed', [
                'attribute' => __('member.name'),
            ]) . ' : ' . $e->getMessage();
            return false;
        }
    }
}
