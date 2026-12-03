<?php

namespace App\MainCms\Models\Member;

use App\Models\User;
use App\Traits\Models\LocalizationContent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;

class MemberMedia extends Model
{
    use HasFactory, SoftDeletes, LocalizationContent;

    protected $langForeignKey = 'media_id';

    protected $table = 'member_medias';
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
        return $this->hasMany(MemberMediaLang::class, 'media_id');
    }

    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id');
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
        return Storage::url(config('cmsConfig.system.file.member.media.path') . $this->member_id . '/' . $this->files['file']);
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

        if (
            $type == 'jpg' || $type == 'jpeg' || $type == 'png' ||
            $type == 'svg' || $type == 'jpg' || $type == 'webp'
        ) {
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
