<?php

namespace App\Models\Content;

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

class ContentSection extends Model
{
    use HasFactory, SoftDeletes, LocalizationContent;

    protected $langForeignKey = 'section_id';

    protected $guarded = [];

    protected $casts = [
        'election_enabled' => 'boolean',
        'election_starts_at' => 'datetime',
        'election_ends_at' => 'datetime',
        'election_closed_at' => 'datetime',
        'cover' => 'array',
        'banner' => 'array',
        'addon_fields' => 'array',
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
        return $this->hasMany(ContentSectionLang::class, 'section_id');
    }

    public function categories()
    {
        return $this->hasMany(ContentCategory::class, 'section_id');
    }

    public function posts()
    {
        return $this->hasMany(ContentPost::class, 'section_id');
    }

    public function templateList()
    {
        return $this->belongsTo(Template::class, 'template_list_id');
    }

    public function templateDetailCategory()
    {
        return $this->belongsTo(Template::class, 'template_detail_category_id');
    }

    public function templateDetailPost()
    {
        return $this->belongsTo(Template::class, 'template_detail_post_id');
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
