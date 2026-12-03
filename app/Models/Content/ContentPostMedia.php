<?php

namespace App\Models\Content;

use App\Models\User;
use App\Traits\Models\LocalizationContent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;

class ContentPostMedia extends Model
{
    use HasFactory, SoftDeletes, LocalizationContent;

    protected $langForeignKey = 'media_id';

    protected $table = 'content_post_medias';
    protected $guarded = [];

    protected $casts = [
        'files' => 'array',
        'config' => 'array',
    ];

    protected $appends = [
        'icon',
        'file_src'
    ];

    public function langs()
    {
        return $this->hasMany(ContentPostMediaLang::class, 'media_id');
    }

    public function post()
    {
        return $this->belongsTo(ContentPost::class, 'post_id');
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
        return Storage::url($this->files['file']);
    }

    private function getExtension($file)
    {
        return pathinfo(Storage::url($file))['extension'];
    }

    public function getIconAttribute()
    {
        $type = '';

        if ($this->files['file'] != null) {
            $type = $this->getExtension($this->files['file']);
        }

        if ($type == 'jpg' || $type == 'jpeg' || $type == 'png' ||
            $type == 'svg' || $type == 'jpg' || $type == 'webp') {
            $ext = 'image';
        } elseif ($type == 'mp4' || $type == 'webm') {
            $ext = 'video';
        } elseif ($type == 'mp3') {
            $ext = 'audio';
        } elseif ($type == 'pdf') {
            $ext = 'pdf';
        } elseif ($type == 'doc' || $type == 'docx') {
            $ext = 'word';
        } elseif ($type == 'ppt' || $type == 'pptx') {
            $ext = 'powerpoint';
        } elseif ($type == 'xls' || $type == 'xlsx') {
            $ext = 'excel';
        } else {
            $ext = 'alt';
        }

        return $ext;
    }
}
