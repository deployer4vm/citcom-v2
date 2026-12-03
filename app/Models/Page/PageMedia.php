<?php

namespace App\Models\Page;

use App\Models\User;
use App\Traits\Models\LocalizationContent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;

class PageMedia extends Model
{
    use HasFactory, SoftDeletes, LocalizationContent;

    protected $langForeignKey = 'media_id';

    protected $table = 'page_medias';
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
        return $this->hasMany(PageMediaLang::class, 'media_id');
    }

    public function page()
    {
        return $this->belongsTo(Page::class, 'page_id');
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
        if (filter_var($this->files['file'], FILTER_VALIDATE_URL)) {
            return $this->files['file'];
        }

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
            $ext = 'rr-play-alt';
        } elseif ($type == 'mp3') {
            $ext = 'rr-volume';
        } elseif ($type == 'pdf') {
            $ext = 'rs-file-pdf';
        } elseif ($type == 'doc' || $type == 'docx') {
            $ext = 'rs-file-word';
        } elseif ($type == 'ppt' || $type == 'pptx') {
            $ext = 'rs-file-powerpoint';
        } elseif ($type == 'xls' || $type == 'xlsx') {
            $ext = 'rs-file-excel';
        } else {
            $ext = 'ee-document';
        }

        return $ext;
    }
}
