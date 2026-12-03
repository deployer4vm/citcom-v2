<?php

namespace App\Models\Document;

use App\Models\User;
use App\Traits\Models\LocalizationContent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;

class DocumentFile extends Model
{
    use HasFactory, SoftDeletes, LocalizationContent;

    protected $langForeignKey = 'document_file_id';

    protected $guarded = [];

    protected $casts = [
        'cover' => 'json',
        'config' => 'json',
        'addon_fields' => 'json',
        'custom_fields' => 'json',
    ];

    protected $appends = [
        'cover_src',
        'file_src'
    ];

    public function langs()
    {
        return $this->hasMany(DocumentFileLang::class, 'document_file_id');
    }

    public function document()
    {
        return $this->belongsTo(Document::class, 'document_id');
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

    public function scopePublish($query)
    {
        return $query->where('publish', 1);
    }

    public function scopePublic($query)
    {
        return $query->where('public', 1);
    }

    public function scopeApproved($query)
    {
        return $query->where('approved', 1);
    }

    public function scopeLocked($query)
    {
        return $query->where('locked', 1);
    }

    /**
     * Scope
     * =========================================================================
     */

    public function getCoverSrcAttribute()
    {
        $cover = config('cmsConfig.website.default.content_cover');
        if (!$this->cover['filepath']) {
            return $cover;
        }

        if (filter_var($this->cover['filepath'], FILTER_VALIDATE_URL)) {
            return $this->cover['filepath'];
        }

        return Storage::url($this->cover['filepath']);
    }

    public function getFileSrcAttribute()
    {
        $type = $this->type;

        if ($type == '0') {
            return Storage::url(config('cmsConfig.system.file.document.path') . $this->document_id . '/' . $this->file);
        }

        if ($type == '1') {
            return Storage::url($this->file);
        }

        if ($type == '2') {
            return $this->file;
        }

    }

}
