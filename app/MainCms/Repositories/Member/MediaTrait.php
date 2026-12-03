<?php

namespace App\MainCms\Repositories\Member;

use App\MainCms\Models\Member\MemberMedia;
use App\MainCms\Models\Member\MemberMediaLang;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

trait MediaTrait
{
    /**
     * List
     * 
     * @param array $filter
     * @param int $limit
     * @param bool $withPaginate
     * @param array $orderBy
     */
    public function listMedia(
        array $filter,
        int $limit = 10,
        bool $withPaginate = true,
        array $orderBy = []
    ) {
        if (!isset($filter['with']))
            $filter['with'] = [];

        $this->autoResource['Media'] = MemberMedia::with($filter['with']);

        if (!empty($filter['q'])) {
            $this->autoResource['Media'] = $this->autoResource['Media']
                ->where(function ($m) use ($filter) {
                    $m = $m->whereHas('langs', function ($m2) use ($filter) {
                        $m2->where('lang', config('cmsConfig.system.language.default'))
                            ->whereAny(['title', 'description'], 'LIKE', '%' . $filter['q'] . '%');
                    });
                });

            unset($filter['q']);
        }

        $return = $this->_list(
            $this->autoResource['Media'],
            $filter,
            $limit,
            $withPaginate,
            $orderBy
        );

        $this->autoResource['Media'] = MemberMedia::class;

        return $return;
    }

    /**
     * Get Model
     * 
     * @param int|array $where
     * 
     * @return mixed
     */
    public function getMediaModel($where)
    {
        $query = MemberMedia::query();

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
    public function createMedia(array $input = [])
    {
        // validation

        DB::beginTransaction();

        try {
            // validation file
            if ($this->createMedia_Validate($input) == false) {
                return false;
            }

            $position = MemberMedia::where('member_id', $input['member_id'])->where('category', $input['category'])->max('position') + 1;
            $input['position'] = $position;

            $create = $this->_autoResourceCreate('createMedia', [$input]);
            if ($create == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            // set language
            $this->createMedia_SetLanguage($create['id'], $input);

            DB::commit();
            return $create;

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\MainCms\Repositories\MediaTrait createMedia() : ' . $e);

            $this->error = __('alert.text.create_failed', [
                'attribute' => __('member.media.name')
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
    private function createMedia_Validate(&$input): bool
    {
        if (isset($input['files'])) {
            $file = $input['files']['file'] ?? null;
            // $thumbnail = $input['files']['thumbnail'] ?? null;

            if ($file) {
                $fileName = $file->getClientOriginalName();
                if (file_exists(storage_path('app/public/member/media/' . $input['member_id'] . '/' . $fileName))) {
                    $fileName = str()->random(3) . '-' . $file->getClientOriginalName();
                }

                if (isset($input['old_file'])) {
                    Storage::delete(config('cmsConfig.system.file.member.media.path') . '/' . $input['member_id'] . '/' . $input['old_file']);
                }

                Storage::put(
                    config('cmsConfig.system.file.member.media.path') . '/' . $input['member_id'] . '/' . $fileName,
                    file_get_contents($file)
                );
            }

            // if ($thumbnail) {
            //     $fileThumbnail = $file->getClientOriginalName();
            //     if (file_exists(storage_path('app/public/member/media/' . $input['member_id'] . '/' . $fileThumbnail))) {
            //         $fileThumbnail = str()->random(3) . '-' . $file->getClientOriginalName();
            //     }

            //     if (isset($input['old_thumbnail']))
            //         Storage::delete(config('cmsConfig.system.file.member.media.path') . '/' . $input['member_id'] . '/' . $input['old_thumbnail']);

            //     Storage::put(
            //         config('cmsConfig.system.file.member.media.path') . '/' . $input['member_id'] . '/' . $fileThumbnail,
            //         file_get_contents($file)
            //     );
            // }

            $input['files'] = [
                'file' => $file ? $fileName : ($input['old_file'] ?? null),
                'thumbnail' => null,
            ];
        }

        return true;
    }

    /**
     * Set Language
     * 
     * @param int $mediaId
     * @param array $input
     * 
     * @return void
     */
    private function createMedia_SetLanguage(int $mediaId, array $input = []): void
    {
        foreach ($this->listLanguage($input['multiple_lang']) as $key => $value) {
            MemberMediaLang::create([
                'media_id' => $mediaId,
                'lang' => $key,
                'title' => $input['title_' . $key],
                'description' => $input['description_' . $key],
                'category' => $input['category_' . $key],
                'client' => $input['client_' . $key] ?? null,
                'project_schedule' => $input['project_schedule_' . $key] ?? null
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
    public function updateMedia($where, array $input)
    {
        $oldMedia = $this->getMedia($where);
        if (!$oldMedia) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('member.media.name')
            ]);
            return false;
        }

        // validation file
        if ($this->createMedia_Validate($input) == false) {
            return false;
        }

        DB::beginTransaction();

        try {

            $update = $this->_autoResourceUpdate('updateMedia', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            // set language
            MemberMediaLang::where('media_id', $oldMedia['id'])->delete();
            $this->createMedia_SetLanguage($oldMedia['id'], $input);

            DB::commit();
            return $this->getMedia($where);

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\MainCms\Repositories\MediaTrait updateMedia() : ' . $e);

            $this->error = __('alert.text.update_failed', [
                'attribute' => __('member.media.name')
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
    public function updateMedia_Only($where, array $input)
    {
        $oldMedia = $this->getMedia($where);
        if (!$oldMedia) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('member.media.name')
            ]);
            return false;
        }

        try {

            $update = $this->_autoResourceUpdate('updateMedia', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            return $this->getMedia($where);

        } catch (Exception $e) {

            Log::error('app\MainCms\Repositories\MediaTrait updateMediaOnly() : ' . $e);

            $this->error = __('alert.text.update_failed', [
                'attribute' => __('member.media.name')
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
    public function updateMedia_PositionDrag($where, int $position)
    {
        $oldMedia = $this->getMediaModel($where);
        if (!$oldMedia) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('member.media.name')
            ]);
            return false;
        }

        try {

            $oldMedia->position = $position;
            if (Auth::guard()->check()) {
                $oldMedia->updated_by = Auth::user()['id'];
            }
            $oldMedia->save();

            return $oldMedia;

        } catch (Exception $e) {

            Log::error('app\MainCms\Repositories\MediaTrait updateMedia_PositionDrag() : ' . $e);

            $this->error = __('alert.text.update_failed', [
                'attribute' => __('member.media.name')
            ]) . ' : ' . $e->getMessage();
            return false;
        }
    }

    /**
     * Reset Position
     * 
     * @param int $memberId
     * 
     * @return bool
     */
    public function updateMedia_ResetPosition(int $memberId): bool
    {
        try {

            $medias = MemberMedia::where('member_id', $memberId)->get();
            foreach ($medias as $key => $value) {
                $position = ($key + 1);
                $value->update([
                    'position' => $position
                ]);
            }

            return true;

        } catch (Exception $e) {

            Log::error('app\MainCms\Repositories\MediaTrait updateMedia_ResetPosition() : ' . $e);

            $this->error = __('alert.text.update_failed', [
                'attribute' => __('member.media.name')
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
    public function updateMedia_Position($where, int $position)
    {
        $oldMedia = $this->getMediaModel($where);
        if (!$oldMedia) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('member.media.name')
            ]);
            return false;
        }

        try {

            if ($position >= 1) {

                MemberMedia::where('member_id', $oldMedia['member_id'])
                    ->where('position', $position)
                    ->update([
                        'position' => $oldMedia['position'],
                    ]);

                $oldMedia->position = $position;
                if (Auth::guard()->check()) {
                    $oldMedia->updated_by = Auth::user()['id'];
                }
                $oldMedia->save();

                return $oldMedia;

            } else {
                $this->error = __('alert.text.update_failed', [
                    'attribute' => __('member.media.name')
                ]);
                return false;
            }

        } catch (Exception $e) {

            Log::error('app\MainCms\Repositories\MediaTrait updateMedia_Position() : ' . $e);

            $this->error = __('alert.text.update_failed', [
                'attribute' => __('member.media.name')
            ]) . ' : ' . $e->getMessage();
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
    public function forceDeleteMedia($where): bool
    {
        $oldMedia = MemberMedia::withTrashed()->firstWhere($where);
        if (!$oldMedia) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('member.media.name')
            ]);
            return false;
        }

        try {

            if ($oldMedia['locked']) {
                $this->error = __('alert.text.delete_failed_used', [
                    'attribute' => __('member.media.name')
                ]);
                return false;
            }

            $oldMedia->langs()->delete();
            $oldMedia->forceDelete();

            return true;

        } catch (Exception $e) {
            Log::error('app\MainCms\Repositories\MediaTrait forceDeleteMedia() : ' . $e);

            $this->error = __('alert.text.delete_failed', [
                'attribute' => __('member.media.name')
            ]) . ' : ' . $e->getMessage();
            return false;
        }
    }
}