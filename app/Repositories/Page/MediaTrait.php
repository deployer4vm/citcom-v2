<?php

namespace App\Repositories\Page;

use App\Models\Page\PageMedia;
use App\Models\Page\PageMediaLang;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

Trait MediaTrait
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
    )
    {
        if (!isset($filter['with'])) $filter['with'] = [];

        $this->autoResource['Media'] = PageMedia::with($filter['with']);

        if (!empty($filter['q'])) {
            $this->autoResource['Media'] = $this->autoResource['Media']
                ->where(function ($m) use ($filter) {
                    $m = $m->whereHas('langs',function($m2) use ($filter) {
                        $m2->where('lang', config('cmsConfig.system.language.default'))
                            ->whereAny(['title', 'description'], 'LIKE', '%'.$filter['q'].'%');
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

        $this->autoResource['Media'] = PageMedia::class;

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
        $query = PageMedia::query();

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
        if ($this->createMedia_Validate($input) == false)
            return false;

        DB::beginTransaction();

        try {

            $position = PageMedia::where('page_id', $input['page_id'])->max('position')+1;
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

            Log::error('app\Repositories\Page\MediaTrait createMedia() : '.$e);

            $this->error =  __('alert.text.create_failed', [
                'attribute' => __('page.media.name')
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
        private function createMedia_Validate(&$input): bool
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
        private function createMedia_SetLanguage(int $mediaId, array $input = []): void
        {
            foreach ($this->listLanguage($input['multiple_lang']) as $key => $value) {
                PageMediaLang::create([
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
    public function updateMedia($where, array $input)
    {
        $oldMedia = $this->getMedia($where);
        if (!$oldMedia) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('page.media.name')
            ]);
            return false;
        }

         // validation
        if ($this->createMedia_Validate($input) == false)
            return false;

        DB::beginTransaction();

        try {

            $update = $this->_autoResourceUpdate('updateMedia', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            // set language
            PageMediaLang::where('media_id', $oldMedia['id'])->delete();
            $this->createMedia_SetLanguage($oldMedia['id'], $input);

            DB::commit();
            return $this->getMedia($where);

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\Page\MediaTrait updateMedia() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('page.media.name')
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
    public function updateMedia_Only($where, array $input)
    {
        $oldMedia = $this->getMedia($where);
        if (!$oldMedia) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('page.media.name')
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

            Log::error('app\Repositories\Page\MediaTrait updateMediaOnly() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('page.media.name')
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
    public function updateMedia_PositionDrag($where, int $position)
    {
        $oldMedia = $this->getMediaModel($where);
        if (!$oldMedia) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('page.media.name')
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

            Log::error('app\Repositories\Page\MediaTrait updateMedia_PositionDrag() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('page.media.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Reset Position
     * 
     * @param int $pageId
     * 
     * @return bool
     */
    public function updateMedia_ResetPosition(int $pageId): bool
    {
        try {
            
           $medias = PageMedia::where('page_id', $pageId)->get();
           foreach ($medias as $key => $value) {
                $position = ($key+1);
                $value->update([
                    'position' => $position
                ]);
           }

           return true;
            
        } catch (Exception $e) {

            Log::error('app\Repositories\Page\MediaTrait updateMedia_ResetPosition() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('page.media.name')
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
    public function updateMedia_Position($where, int $position)
    {
        $oldMedia = $this->getMediaModel($where);
        if (!$oldMedia) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('page.media.name')
            ]);
            return false;
        }

        try {
            
            if ($position >= 1) {
                
                PageMedia::where('page_id', $oldMedia['page_id'])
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
                $this->error =  __('alert.text.update_failed', [
                    'attribute' => __('page.media.name')
                ]);
                return false;
            }
            
        } catch (Exception $e) {

            Log::error('app\Repositories\Page\MediaTrait updateMedia_Position() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('page.media.name')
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
    public function forceDeleteMedia($where): bool
    {
        $oldMedia = PageMedia::withTrashed()->firstWhere($where);
        if (!$oldMedia) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('page.media.name')
            ]);
            return false;
        }

        try {
            
            if ($oldMedia['locked']) {
                $this->error = __('alert.text.delete_failed_used', [
                    'attribute' => __('page.media.name')
                ]);
                return false;
            }

            $oldMedia->langs()->delete();
            $oldMedia->forceDelete();
    
            return true;
            
        } catch (Exception $e) {
            Log::error('app\Repositories\Page\MediaTrait forceDeleteMedia() : '.$e);

            $this->error = __('alert.text.delete_failed', [
                'attribute' => __('page.media.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }
}