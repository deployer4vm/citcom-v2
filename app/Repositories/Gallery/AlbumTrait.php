<?php

namespace App\Repositories\Gallery;

use App\Models\Gallery\GalleryAlbum;
use App\Models\Gallery\GalleryAlbumLang;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

trait AlbumTrait
{
    /**
     * List
     * 
     * @param array $filter
     * @param int $limit
     * @param bool $withPaginate
     * @param array $orderBy
     */
    public function listAlbum(
        array $filter, 
        int $limit = 10, 
        bool $withPaginate = true, 
        array $orderBy = []
    )
    {
        if (!isset($filter['with'])) $filter['with'] = [];

        $this->autoResource['Album'] = GalleryAlbum::with($filter['with']);

        if (!empty($filter['q'])) {
            $filter['searchField'] = $this->autoResourceSearchField['Album'];
            $this->autoResource['Album'] = $this->autoResource['Album']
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
            $this->autoResource['Album'],
            $filter,
            $limit,
            $withPaginate,
            $orderBy
        );

        $this->autoResource['Album'] = GalleryAlbum::class;

        return $return;
    }

    /**
     * Get Model
     * 
     * @param int|array $where
     * 
     * @return mixed
     */
    public function getAlbumModel($where)
    {
        $query = GalleryAlbum::query();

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
    public function createAlbum(array $input = [])
    {
        // validation
        if ($this->createAlbum_Validate($input) == false)
            return false;

        // check approval
        $cfgApproval = config('cmsConfig.module.gallery.approval.album');
        if ($cfgApproval['active'] && Auth::user()->hasRole($cfgApproval['role'])) {
            $input['approval'] = 2;
        }
        
        DB::beginTransaction();

        try {

            $position = GalleryAlbum::max('position')+1;
            $input['position'] = $position;
            
            $create = $this->_autoResourceCreate('createAlbum', [$input]);
            if ($create == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            // set language
            $this->createAlbum_SetLanguage($create['id'], $input);

            DB::commit();
            return $create;
            
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\Gallery\AlbumTrait createAlbum() : '.$e);

            $this->error =  __('alert.text.create_failed', [
                'attribute' => __('gallery.album.name')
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
        private function createAlbum_Validate(&$input): bool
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
                'show_description' => isset($input['config']['show_description']) ? $input['config']['show_description'] : 0,
                'show_cover' => isset($input['config']['show_cover']) ? $input['config']['show_cover'] : 0,
                'show_banner' => isset($input['config']['show_banner']) ? $input['config']['show_banner'] : 0,
                'show_custom_field' => isset($input['config']['show_custom_field']) ? $input['config']['show_custom_field'] : 0,

                'type_image' => isset($input['config']['type_image']) ? $input['config']['type_image'] : 0,
                'type_video' => isset($input['config']['type_video']) ? $input['config']['type_video'] : 0,

                'file_show_title' => isset($input['config']['file_title']) ? $input['config']['file_title'] : 0,
                'file_show_description' => isset($input['config']['file_description']) ? $input['config']['file_description'] : 0,
                'file_show_custom_field' => isset($input['config']['file_custom_field']) ? $input['config']['file_custom_field'] : 0,
                'file_full_action' => isset($input['config']['file_full_action']) ? $input['config']['file_full_action'] : 0,
                'file_paginate' => isset($input['config']['file_paginate']) ? $input['config']['file_paginate'] : 0,
                'file_limit' => isset($input['config']['file_limit']) ? $input['config']['file_limit'] : 0,
                'file_order_by' => isset($input['config']['file_order_by']) ? $input['config']['file_order_by'] : 'position',
                'file_order_type' => isset($input['config']['file_order_type']) ? $input['config']['file_order_type'] : 'ASC',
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
         * @param int $album
         * @param array $input
         * 
         * @return void
         */
        private function createAlbum_SetLanguage(int $album, array $input = []): void
        {
            foreach ($this->listLanguage($input['multiple_lang']) as $key => $value) {
                GalleryAlbumLang::create([
                    'album_id' => $album,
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
    public function updateAlbum($where, array $input)
    {
        $oldAlbum = $this->getAlbum($where);
        if (!$oldAlbum) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('gallery.album.name')
            ]);
            return false;
        }

         // validation
        if ($this->createAlbum_Validate($input) == false)
            return false;

        DB::beginTransaction();

        try {

            $update = $this->_autoResourceUpdate('updateAlbum', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            // set language
            GalleryAlbumLang::where('album_id', $oldAlbum['id'])->delete();
            $this->createAlbum_SetLanguage($oldAlbum['id'], $input);

            DB::commit();
            return $this->getAlbum($where);

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\Gallery\AlbumTrait updateAlbum() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('gallery.album.name')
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
    public function updateAlbum_Only($where, array $input)
    {
        $oldAlbum = $this->getAlbum($where);
        if (!$oldAlbum) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('gallery.album.name')
            ]);
            return false;
        }

        try {

            $update = $this->_autoResourceUpdate('updateAlbum', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }
            
            return $this->getAlbum($where);

        } catch (Exception $e) {

            Log::error('app\Repositories\Gallery\AlbumTrait updateAlbum_Only() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('gallery.album.name')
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
    public function updateAlbum_PositionDrag($where, int $position)
    {
        $oldAlbum = $this->getAlbumModel($where);
        if (!$oldAlbum) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('gallery.album.name')
            ]);
            return false;
        }

        try {
            
            $oldAlbum->position = $position;
            if (Auth::guard()->check()) {
                $oldAlbum->updated_by = Auth::user()['id'];
            }
            $oldAlbum->save();

            return $oldAlbum;
            
        } catch (Exception $e) {

            Log::error('app\Repositories\Gallery\AlbumTrait updateAlbum_PositionDrag() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('gallery.album.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Reset Position
     * 
     * @return bool 
     */
    public function updateAlbum_ResetPosition(): bool
    {
        try {
            
            $albums = GalleryAlbum::all();
            foreach ($albums as $key => $value) {
                    $position = ($key+1);
                    $value->update([
                        'position' => $position
                    ]);
            }

            return true;
            
        } catch (Exception $e) {

            Log::error('app\Repositories\Gallery\AlbumTrait updateAlbum_ResetPosition() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('gallery.album.name')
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
    public function updateAlbum_Position($where, int $position)
    {
        $oldAlbum = $this->getAlbumModel($where);
        if (!$oldAlbum) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('gallery.album.name')
            ]);
            return false;
        }

        try {
            
            if ($position >= 1) {
                
                GalleryAlbum::where('position', $position)
                    ->update([
                        'position' => $oldAlbum['position'],
                    ]);
    
                $oldAlbum->position = $position;
                if (Auth::guard()->check()) {
                    $oldAlbum->updated_by = Auth::user()['id'];
                }
                $oldAlbum->save();

                return $oldAlbum;
                
            } else {
                $this->error =  __('alert.text.update_failed', [
                    'attribute' => __('gallery.album.name')
                ]);
                return false;
            }
            
        } catch (Exception $e) {

            Log::error('app\Repositories\Gallery\AlbumTrait updateAlbum_Position() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('gallery.album.name')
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
    public function updateAlbum_recordHits($where): void
    {
        $album = $this->getAlbumModel($where);

        if (empty(Session::get('GalleryAlbumHits-'.$album['id']))) {
            Session::put('GalleryAlbumHits-'.$album['id'], $album['id']);
            $album->hits = ($album['hits']+1);
            $album->timestamps = false;
            $album->save();
        }
    }

    /**
     * Force Delete
     * 
     * @param int|array $where
     * 
     * @return bool
     */
    public function forceDeleteAlbum($where): bool
    {
        $oldAlbum = GalleryAlbum::withTrashed()->firstWhere($where);
        if (!$oldAlbum) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('gallery.album.name')
            ]);
            return false;
        }

        try {

            if ($oldAlbum['locked'] || $oldAlbum->files()->count() > 0) {
                $this->error = __('alert.text.delete_failed_used', [
                    'attribute' => __('gallery.album.name')
                ]);
                return false;
            }
            
            $oldAlbum->langs()->delete();
            $oldAlbum->menu()->forceDelete();
            $oldAlbum->widgets()->forceDelete();
            $oldAlbum->forceDelete();
    
            return true;
            
        } catch (Exception $e) {
            Log::error('app\Repositories\Gallery\AlbumTrait forceDeleteAlbum() : '.$e);

            $this->error = __('alert.text.delete_failed', [
                'attribute' => __('gallery.album.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }
}