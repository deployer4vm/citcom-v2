<?php

namespace App\Models\Document;

use App\Models\Master\Template;
use App\Models\Master\Url;
use App\Models\Menu\Menu;
use App\Models\User;
use App\Models\Widget\Widget;
use App\Traits\Models\LocalizationContent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;

class Document extends Model
{
    use HasFactory, SoftDeletes, LocalizationContent;

    protected $langForeignKey = 'document_id';

    protected $guarded = [];

    protected $casts = [
        'roles' => 'json',
        'cover' => 'json',
        'banner' => 'json',
        'config' => 'json',
        'addon_fields' => 'json',
        'custom_fields' => 'json',
    ];

    protected $appends = [
        'cover_src',
        'banner_src'
    ];

    public function langs()
    {
        return $this->hasMany(DocumentLang::class, 'document_id');
    }

    public function files()
    {
        return $this->hasMany(DocumentFile::class, 'document_id');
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
    public function indexUrl()
    {
        return $this->morphOne(Url::class, 'urlable');
    }

    public function menus()
    {
        return $this->morphMany(Menu::class, 'menuable');
    }

    public function widgets()
    {
        return $this->morphMany(Widget::class, 'moduleable');
    }

    /**
     * Scope
     * =========================================================================
     */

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

    public function scopeDetail($query)
    {
        return $query->where('detail', 1);
    }

    public function scopeLocked($query)
    {
        return $query->where('locked', 1);
    }

    /**
     * Attributes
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

    public function getBannerSrcAttribute()
    {
        $banner = config('cmsConfig.website.default.content_banner');
        if (!$this->banner['filepath']) {
            return $banner;
        }

        if (filter_var($this->banner['filepath'], FILTER_VALIDATE_URL)) {
            return $this->banner['filepath'];
        }

        return Storage::url($this->banner['filepath']);
    }
}
