<?php

namespace App\Repositories\Banner;

use App\Models\Banner\BannerFile;
use App\Models\Banner\BannerFileLang;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

Trait FileTrait
{
    /**
     * List
     * 
     * @param array $filter
     * @param int $limit
     * @param bool $withPaginate
     * @param array $orderBy
     */
    public function listFile(
        array $filter, 
        int $limit = 10, 
        bool $withPaginate = true, 
        array $orderBy = []
    )
    {
        if (!isset($filter['with'])) $filter['with'] = [];

        $this->autoResource['File'] = BannerFile::with($filter['with']);

        if (!empty($filter['q'])) {
            $this->autoResource['File'] = $this->autoResource['File']
                ->where(function ($m) use ($filter) {
                    $m = $m->orWhereHas('langs',function($m2) use ($filter) {
                        $m2->where('lang', config('cmsConfig.system.language.default'))
                            ->whereAny(['title', 'description'], 'LIKE', '%'.$filter['q'].'%');
                    });
                });

            unset($filter['q']);
        }
        
        $return = $this->_list(
            $this->autoResource['File'],
            $filter,
            $limit,
            $withPaginate,
            $orderBy
        );

        $this->autoResource['File'] = BannerFile::class;

        return $return;
    }

    /**
     * Get Model
     * 
     * @param int|array $where
     * 
     * @return mixed
     */
    public function getFileModel($where)
    {
        $query = BannerFile::query();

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
    public function createFile(array $input = [])
    {
        // validation
        if ($this->createFile_Validate($input) == false)
            return false;

        DB::beginTransaction();

        try {

            $position = BannerFile::where('banner_id', $input['banner_id'])->max('position')+1;
            $input['position'] = $position;

            $create = $this->_autoResourceCreate('createFile', [$input]);
            if ($create == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            // set language
            $this->createFile_SetLanguage($create['id'], $input);
            
            DB::commit();
            return $create;

        } catch (Exception $e) {
            DB::rollBack();

            if (isset($input['file']) && $input['file']) {
                Storage::delete(config('cmsConfig.system.file.banner.path').$input['banner_id'].
                    '/'.$input['file']);
            }

            if (isset($input['thumbnail']) && $input['thumbnail']) {
                Storage::delete(config('cmsConfig.system.file.banner.thumbnail.path').$input['banner_id'].
                    '/'.$input['thumbnail']);
            }

            Log::error('app\Repositories\Banner\FileTrait createFile() : '.$e);

            $this->error =  __('alert.text.create_failed', [
                'attribute' => __('banner.file.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Create Multiple
     * 
     * @param array $input
     * 
     * @return bool|array
     */
    public function createFile_Multiple(array $input = [])
    {
        $input['config'] = [
            'show_title' => 1,
            'show_description' => 1,
            'show_url' => 0,
            'show_custom_field' => 0,
        ];

        $fileUpload = $input['file'];
        $fileName = $fileUpload->getClientOriginalName();
        if (file_exists(storage_path(config('cmsConfig.system.file.banner.path').$input['banner_id'].'/'.$fileName))) {
            $fileName = Str::random(3).'-'.$fileUpload->getClientOriginalName();
        }

        Storage::put(config('cmsConfig.system.file.banner.path').$input['banner_id'].'/'.$fileName, 
            file_get_contents($fileUpload));
    
        $input['file'] = $fileName;

        DB::beginTransaction();

        try {
            
            $position = BannerFile::where('banner_id', $input['banner_id'])->max('position')+1;
            $input['position'] = $position;

            $create = $this->_autoResourceCreate('createFile', [$input]);
            if ($create == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            // set language
            $input['multiple_lang'] = false;
            $input['title_'.config('cmsConfig.system.language.default')] = null;
            $input['description_'.config('cmsConfig.system.language.default')] = null;
            $this->createFile_SetLanguage($create['id'], $input);
            
            DB::commit();
            return $create;

        } catch (Exception $e) {
            DB::rollBack();

            if (isset($input['file']) && $input['file']) {
                Storage::delete(config('cmsConfig.system.file.banner.path').$input['banner_id'].
                    '/'.$input['file']);
            }

            Log::error('app\Repositories\Banner\FileTrait createFile_Multiple() : '.$e);

            $this->error =  __('alert.text.create_failed', [
                'attribute' => __('banner.file.name')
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
        private function createFile_Validate(&$input): bool
        {
            if ($input['type'] == '0') {
                
                // from upload
                if ($input['image_type'] == '0' && isset($input['file_image_upload']) && $input['file_image_upload']) {
                    $fileUpload = $input['file_image_upload'];
                    $fileName = $fileUpload->getClientOriginalName();
                    if (file_exists(storage_path(config('cmsConfig.system.file.banner.path').$input['banner_id'].'/'.$fileName))) {
                        $fileName = Str::random(3).'-'.$fileUpload->getClientOriginalName();
                    }

                    if (isset($input['old_file'])) {
                        Storage::delete(config('cmsConfig.system.file.banner.path').$input['banner_id'].
                            '/'.$input['old_file']);
                    }
        
                    Storage::put(config('cmsConfig.system.file.banner.path').$input['banner_id'].'/'.$fileName, 
                        file_get_contents($fileUpload));

                    $input['file'] = $fileName;
                }

                // from filemanager
                if ($input['image_type'] == '1') {
                    $input['file'] = Str::replace(url('/storage'), '', $input['file_filemanager']);
                }

                // from url
                if ($input['image_type'] == '2') {
                    $input['file'] = $input['file_url'];
                }
                
            } elseif ($input['type'] == '1') {

                // from upload
                if ($input['video_type'] == '0' && isset($input['file_video_upload']) && $input['file_video_upload']) {
                    $fileUpload = $input['file_video_upload'];
                    $fileName = $fileUpload->getClientOriginalName();
                    if (file_exists(storage_path(config('cmsConfig.system.file.banner.path').$input['banner_id'].'/'.$fileName))) {
                        $fileName = Str::random(3).'-'.$fileUpload->getClientOriginalName();
                    }

                    if (isset($input['old_file'])) {
                        Storage::delete(config('cmsConfig.system.file.banner.path').$input['banner_id'].
                            '/'.$input['old_file']);
                    }
                    
                    Storage::put(config('cmsConfig.system.file.banner.path').$input['banner_id'].'/'.$fileName, 
                        file_get_contents($fileUpload));
                    
                    $input['file'] = $fileName;
                }

                // from youtube
                if ($input['video_type'] == '1') {
                    $input['file'] = $input['file_youtube'];
                }

                if (isset($input['file_thumbnail']) && $input['file_thumbnail']) {
                        
                    $fileThumb = $input['file_thumbnail'];
                    $fileNameThumb = $fileThumb->getClientOriginalName();
                    if (file_exists(storage_path(config('cmsConfig.system.file.banner.thumbnail.path').$input['banner_id'].'/'.$fileNameThumb))) {
                        $fileNameThumb = Str::random(3).'-'.$fileThumb->getClientOriginalName();
                    }

                    if (isset($input['old_thumbnail'])) {
                        Storage::delete(config('cmsConfig.system.file.banner.thumbnail.path').$input['banner_id'].
                            '/'.$input['old_thumbnail']);
                    }
        
                    Storage::put(config('cmsConfig.system.file.banner.thumbnail.path').$input['banner_id'].'/'.$fileNameThumb, 
                        file_get_contents($fileThumb));

                    $input['thumbnail'] = $fileNameThumb;
                }

            }

            $input['config'] = [
                'show_title' => isset($input['config']['show_title']) ? $input['config']['show_title'] : 0,
                'show_description' => isset($input['config']['show_description']) ? $input['config']['show_description'] : 0,
                'show_url' => isset($input['config']['show_url']) ? $input['config']['show_url'] : 0,
                'show_custom_field' => isset($input['config']['show_custom_field']) ? $input['config']['show_custom_field'] : 0,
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
         * @param int $bannerId
         * @param array $input
         * 
         * @return void
         */
        private function createFile_SetLanguage(int $bannerId, array $input = []): void
        {
            foreach ($this->listLanguage($input['multiple_lang']) as $key => $value) {
                BannerFileLang::create([
                    'banner_file_id' => $bannerId,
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
    public function updateFile($where, array $input)
    {
        $oldFile = $this->getFile($where);
        if (!$oldFile) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('banner.file.name')
            ]);
            return false;
        }

         // validation
        if ($this->createFile_Validate($input) == false)
            return false;

        DB::beginTransaction();

        try {

            $update = $this->_autoResourceUpdate('updateFile', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            // set language
            BannerFileLang::where('banner_file_id', $oldFile['id'])->delete();
            $this->createFile_SetLanguage($oldFile['id'], $input);

            DB::commit();
            return $this->getFile($where);

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\Banner\FileTrait updateFile() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('banner.file.name')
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
    public function updateFile_Only($where, array $input)
    {
        $oldFile = $this->getFile($where);
        if (!$oldFile) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('banner.file.name')
            ]);
            return false;
        }

        try {

            $update = $this->_autoResourceUpdate('updateFile', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }
            
            return $this->getFile($where);

        } catch (Exception $e) {

            Log::error('app\Repositories\Banner\FileTrait updateFile_Only() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('banner.file.name')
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
    public function updateFile_PositionDrag($where, int $position)
    {
        $oldFile = $this->getFileModel($where);
        if (!$oldFile) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('banner.file.name')
            ]);
            return false;
        }

        try {
            
            $oldFile->position = $position;
            if (Auth::guard()->check()) {
                $oldFile->updated_by = Auth::user()['id'];
            }
            $oldFile->save();

            return $oldFile;
            
        } catch (Exception $e) {

            Log::error('app\Repositories\Banner\FileTrait updateFile_PositionDrag() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('banner.file.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Reset Position
     * 
     * @param int $bannerId
     * 
     * @return bool
     */
    public function updateFile_ResetPosition(int $bannerId): bool
    {
        try {
            
           $bannerFiles = BannerFile::where('banner_id', $bannerId)->get();
           foreach ($bannerFiles as $key => $value) {
                $position = ($key+1);
                $value->update([
                    'position' => $position
                ]);
           }

           return true;
            
        } catch (Exception $e) {

            Log::error('app\Repositories\Banner\FileTrait updateFile_ResetPosition() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('banner.file.name')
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
    public function updateFile_Position($where, int $position)
    {
        $oldFile = $this->getFileModel($where);
        if (!$oldFile) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('banner.file.name')
            ]);
            return false;
        }

        try {
            
            if ($position >= 1) {
                
                BannerFile::where('banner_id', $oldFile['banner_id'])
                    ->where('position', $position)
                    ->update([
                        'position' => $oldFile['position'],
                    ]);
    
                $oldFile->position = $position;
                if (Auth::guard()->check()) {
                    $oldFile->updated_by = Auth::user()['id'];
                }
                $oldFile->save();

                return $oldFile;
                
            } else {
                $this->error =  __('alert.text.update_failed', [
                    'attribute' => __('banner.file.name')
                ]);
                return false;
            }
            
        } catch (Exception $e) {

            Log::error('app\Repositories\Banner\FileTrait updateFile_Position() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('banner.file.name')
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
    public function forceDeleteFile($where): bool
    {
        $oldFile = BannerFile::withTrashed()->firstWhere($where);
        if (!$oldFile) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('banner.file.name')
            ]);
            return false;
        }

        try {

            if ($oldFile['locked']) {
                $this->error = __('alert.text.delete_failed_used', [
                    'attribute' => __('banner.file.name')
                ]);
                return false;
            }

            if ($oldFile['type'] == '0' && $oldFile['image_type'] == '0' && $oldFile['file']) {
                Storage::delete(config('cmsConfig.system.file.banner.path').$oldFile['banner_id'].
                 '/'.$oldFile['file']);
            }

            if ($oldFile['type'] == '1' && $oldFile['video_type'] == '0' && $oldFile['file']) {
                Storage::delete(config('cmsConfig.system.file.banner.path').$oldFile['banner_id'].
                    '/'.$oldFile['file']);
            }

            if ($oldFile['thumbnail']) {
                Storage::delete(config('cmsConfig.system.file.banner.thumbnail.path').$oldFile['banner_id'].
                    '/'.$oldFile['thumbnail']);
            }
            
            $oldFile->langs()->delete();
            $oldFile->forceDelete();
    
            return true;
            
        } catch (Exception $e) {
            Log::error('app\Repositories\Banner\FileTrait forceDeleteFile() : '.$e);

            $this->error = __('alert.text.delete_failed', [
                'attribute' => __('banner.file.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }
}