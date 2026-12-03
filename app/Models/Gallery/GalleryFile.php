<?php

namespace App\Models\Gallery;

use App\Models\User;
use App\Traits\Models\LocalizationContent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;

class GalleryFile extends Model
{
    use HasFactory, SoftDeletes, LocalizationContent;

    protected $langForeignKey = 'file_id';

    protected $guarded = [];

    protected $casts = [
        'config' => 'array',
        'custom_fields' => 'array',
    ];

    protected $appends = [
        'file_src',
    ];

    public function langs()
    {
        return $this->hasMany(GalleryFileLang::class, 'file_id');
    }

    public function category()
    {
        return $this->belongsTo(GalleryCategory::class, 'category_id');
    }

    public function album()
    {
        return $this->belongsTo(GalleryAlbum::class, 'album_id');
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
     * Attributes
     * =========================================================================
     */

    public function getFileSrcAttribute()
    {
        $type = $this->type;
        $imageType = $this->image_type;
        $videoType = $this->video_type;

        $default = config('cmsConfig.website.default.content_cover');

        if ($type == '0') {
            if ($imageType == '0') {
                return [
                    'image' => Storage::url(config('cmsConfig.system.file.gallery.path').$this->album_id.'/'.$this->file),
                    'video' => '',
                ];
            }

            if ($imageType == '1') {
                return [
                    'image' => Storage::url($this->file),
                    'video'
                ];
            }

            if ($imageType == '2') {
                return [
                    'image' => $this->file,
                    'video' => ''
                ];
            }
        }

        if ($type == '1') {

            $thumbnail = config('cmsConfig.website.default.content_cover');
            if ($this->thumbnail) {
                $thumbnail = Storage::url(config('cmsConfig.system.file.gallery.thumbnail.path').$this->album_id.'/'.$this->thumbnail);
            }

            if ($videoType == '0') {
                return [
                    'image' => $thumbnail,
                    'video' => Storage::url(config('cmsConfig.system.file.gallery.path').$this->album_id.'/'.$this->file),
                ];
            }

            if ($videoType == '1') {
                return [
                    'image' => $this->thumbnail ? $thumbnail : 'https://i.ytimg.com/vi/'.$this->file.'/mqdefault.jpg',
                    'video' => 'https://www.youtube.com/embed/'.$this->file.'?rel=0;showinfo=0',
                ];
            }
        }
    }
}
