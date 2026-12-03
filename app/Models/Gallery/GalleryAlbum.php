<?php

namespace App\Models\Gallery;

use App\Models\Master\Template;
use App\Models\Menu\Menu;
use App\Models\User;
use App\Models\Widget\Widget;
use App\Traits\Models\LocalizationContent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;

class GalleryAlbum extends Model
{
    use HasFactory, SoftDeletes, LocalizationContent;

    protected $langForeignKey = 'album_id';

    protected $guarded = [];

    protected $casts = [
        'cover' => 'array',
        'banner' => 'array',
        'config' => 'array',
        'custom_fields' => 'array',
        'seo' => 'array',
    ];

    protected $appends = [
        'cover_src',
        'banner_src'
    ];

    public function langs()
    {
        return $this->hasMany(GalleryAlbumLang::class, 'album_id');
    }

    public function category()
    {
        return $this->belongsTo(GalleryCategory::class, 'category_id');
    }

    public function files()
    {
        return $this->hasMany(GalleryFile::class, 'album_id');
    }

    public function template()
    {
        return $this->belongsTo(Template::class, 'template_id');
    }

    public function createBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updateBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deleteBy()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    /**
     * Relation Other Table
     * =========================================================================
     */

    public function menu()
    {
        return $this->morphMany(Menu::class, 'menuable');
    }

    public function widgets()
    {
        return $this->morphMany(Widget::class, 'moduleable');
    }

    /**
     * Attributes
     * =========================================================================
     */

    public function getCoverSrcAttribute()
    {
        $file = $this->files->first();

        $default = config('cmsConfig.website.default.content_cover');

        if ($this->cover['filepath']) {
            $cover = Storage::url($this->cover['filepath']);
        } else {

            if ($file) {

                if ($file['type'] == 0) {
                    if ($file['image_type'] == 0) {
                        $cover = Storage::url(config('cmsConfig.system.file.gallery.path').'/'.$this->id.'/'.
                            $file['file']);
                    }

                    if ($file['image_type'] == 1) {
                        $cover = Storage::url($file['file']);
                    }

                    if ($file['image_type'] == 2) {
                        $cover = $file['file'];
                    }
                }

                if ($file['type'] == 1) {
                    $thumbnail = $default;
                    if ($file['thumbnail']) {
                        $thumbnail = Storage::url(config('cmsConfig.system.file.gallery.thumbnail.path').$this->id.'/'.$file['thumbnail']);
                    }

                    if ($file['video_type'] == '0') {
                        $cover = $thumbnail;
                    }

                    if ($file['video_type'] == '1') {
                        $cover = $file['thumbnail'] ? $thumbnail : 'https://i.ytimg.com/vi/'.$file['file'].'/mqdefault.jpg';
                    }
                }

            } else {
                $cover = $default;
            }
        }

        return $cover;
    }

    public function getBannerSrcAttribute()
    {
        $banner = config('cmsConfig.website.default.content_banner');
        if ($this->banner['filepath']) {
            $banner = Storage::url($this->banner['filepath']);
        }

        return $banner;
    }
}
