<?php

namespace App\Repositories\Content;

use App\Models\Content\ContentPostMedia;
use App\Models\Content\ContentPostMediaLang;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

trait PostMediaTrait
{
    /**
     * List
     * 
     * @param array $filter
     * @param int $limit
     * @param bool $withPaginate
     * @param array $orderBy
     */
    public function listPostMedia(
        array $filter, 
        int $limit = 10, 
        bool $withPaginate = true, 
        array $orderBy = []
    )
    {
        if (!isset($filter['with'])) $filter['with'] = [];

        $this->autoResource['PostMedia'] = ContentPostMedia::with($filter['with']);

        if (!empty($filter['q'])) {
            $this->autoResource['PostMedia'] = $this->autoResource['PostMedia']
                ->where(function ($m) use ($filter) {
                    $m = $m->whereHas('langs',function($m2) use ($filter) {
                        $m2->where('lang', config('cmsConfig.system.language.default'))
                            ->whereAny(['title', 'description'], 'LIKE', '%'.$filter['q'].'%');
                    });
                });

            unset($filter['q']);
        }
        
        $return = $this->_list(
            $this->autoResource['PostMedia'],
            $filter,
            $limit,
            $withPaginate,
            $orderBy
        );

        $this->autoResource['PostMedia'] = ContentPostMedia::class;

        return $return;
    }

    /**
     * Get Model
     * 
     * @param int|array $where
     * 
     * @return mixed
     */
    public function getPostMediaModel($where)
    {
        $query = ContentPostMedia::query();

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
    public function createPostMedia(array $input = [])
    {
        // validation
        if ($this->createPostMedia_Validate($input) == false)
            return false;

        DB::beginTransaction();

        try {

            $position = ContentPostMedia::where('post_id', $input['post_id'])->max('position')+1;
            $input['position'] = $position;
            
            $create = $this->_autoResourceCreate('createPostMedia', [$input]);
            if ($create == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            // set language
            $this->createPostMedia_SetLanguage($create['id'], $input);

            DB::commit();
            return $create;
            
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\Content\PostMediaTrait createPostMedia() : '.$e);

            $this->error =  __('alert.text.create_failed', [
                'attribute' => __('content.post_media.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

         /**
         * Media Validate
         * 
         * @param array $input
         * 
         * @return bool
         */
        private function createPostMedia_Validate(&$input): bool
        {
            if ($input['is_youtube']) {
                $input['files'] = [
                    'file' => null,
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
        private function createPostMedia_SetLanguage(int $mediaId, array $input = []): void
        {
            foreach ($this->listLanguage($input['multiple_lang']) as $key => $value) {
                ContentPostMediaLang::create([
                    'media_id' => $mediaId,
                    'lang' => $key,
                    'title' => $input['title_'.$key],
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
    public function updatePostMedia($where, array $input)
    {
        $oldPostMedia = $this->getPostMedia($where);
        if (!$oldPostMedia) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('content.post_media.name')
            ]);
            return false;
        }

         // validation
        if ($this->createPostMedia_Validate($input) == false)
            return false;

        DB::beginTransaction();

        try {

            $update = $this->_autoResourceUpdate('updatePostMedia', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            // set language
            ContentPostMediaLang::where('media_id', $oldPostMedia['id'])->delete();
            $this->createPostMedia_SetLanguage($oldPostMedia['id'], $input);

            DB::commit();
            return $this->getPostMedia($where);

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\Content\PostMediaTrait updatePostMedia() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('content.post_media.name')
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
    public function updatePostMedia_Only($where, array $input)
    {
        $oldPostMedia = $this->getPostMedia($where);
        if (!$oldPostMedia) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('content.post_media.name')
            ]);
            return false;
        }

        try {

            $update = $this->_autoResourceUpdate('updatePostMedia', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }
            
            return $this->getPostMedia($where);

        } catch (Exception $e) {

            Log::error('app\Repositories\Content\PostMediaTrait updatePostMediaOnly() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('content.post_media.name')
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
    public function updatePostMedia_PositionDrag($where, int $position)
    {
        $oldPostMedia = $this->getPostMediaModel($where);
        if (!$oldPostMedia) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('content.post_media.name')
            ]);
            return false;
        }

        try {
            
            $oldPostMedia->position = $position;
            if (Auth::guard()->check()) {
                $oldPostMedia->updated_by = Auth::user()['id'];
            }
            $oldPostMedia->save();

            return $oldPostMedia;
            
        } catch (Exception $e) {

            Log::error('app\Repositories\Content\PostMediaTrait updatePostMedia_PositionDrag() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('content.post_media.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Reset Position
     * 
     * @param int $postId
     * 
     * @return bool
     */
    public function updatePostMedia_ResetPosition(int $postId): bool
    {
        try {
            
           $medias = ContentPostMedia::where('post_id', $postId)->get();
           foreach ($medias as $key => $value) {
                $position = ($key+1);
                $value->update([
                    'position' => $position
                ]);
           }

           return true;
            
        } catch (Exception $e) {

            Log::error('app\Repositories\Content\PostMediaTrait updatePostMedia_ResetPosition() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('content.post_media.name')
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
    public function updatePostMedia_Position($where, int $position)
    {
        $oldPostMedia = $this->getPostMediaModel($where);
        if (!$oldPostMedia) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('content.post_media.name')
            ]);
            return false;
        }

        try {
            
            if ($position >= 1) {
                
                ContentPostMedia::where('post_id', $oldPostMedia['post_id'])
                    ->where('position', $position)
                    ->update([
                        'position' => $oldPostMedia['position'],
                    ]);
    
                $oldPostMedia->position = $position;
                if (Auth::guard()->check()) {
                    $oldPostMedia->updated_by = Auth::user()['id'];
                }
                $oldPostMedia->save();

                return $oldPostMedia;
                
            } else {
                $this->error =  __('alert.text.update_failed', [
                    'attribute' => __('content.post_media.name')
                ]);
                return false;
            }
            
        } catch (Exception $e) {

            Log::error('app\Repositories\Content\PostMediaTrait updatePostMedia_Position() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('content.post_media.name')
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
    public function forceDeletePostMedia($where): bool
    {
        $oldPostMedia = ContentPostMedia::withTrashed()->firstWhere($where);
        if (!$oldPostMedia) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('content.post_media.name')
            ]);
            return false;
        }

        try {
            
            if ($oldPostMedia['locked']) {
                $this->error = __('alert.text.delete_failed_used', [
                    'attribute' => __('content.post_media.name')
                ]);
                return false;
            }

            $oldPostMedia->langs()->delete();
            $oldPostMedia->forceDelete();
    
            return true;
            
        } catch (Exception $e) {
            Log::error('app\Repositories\Content\PostMediaTrait forceDeletePostMedia() : '.$e);

            $this->error = __('alert.text.delete_failed', [
                'attribute' => __('content.post_media.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }
}