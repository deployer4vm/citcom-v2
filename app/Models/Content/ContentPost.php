<?php

namespace App\Models\Content;

use App\Models\Master\Tags\TagType;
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

class ContentPost extends Model
{

    use HasFactory, SoftDeletes, LocalizationContent;

    protected $langForeignKey = 'post_id';

    protected $guarded = [];

    protected $casts = [
        'cover' => 'array',
        'banner' => 'array',
        'addon_fields' => 'array',
        'config' => 'array',
        'custom_fields' => 'array',
        'seo' => 'array',
        'publish_time' => 'datetime',
        'publish_end' => 'datetime'
    ];

    protected $appends = [
        'cover_src',
        'banner_src'
    ];

    public function langs()
    {
        return $this->hasMany(ContentPostLang::class, $this->langForeignKey);
    }

    public function section()
    {
        return $this->belongsTo(ContentSection::class, 'section_id');
    }

    public function category()
    {
        return ContentCategory::whereIn(
            'id',
            array_filter(explode(',', $this->category_id))
        )->get();
    }

    public function media()
    {
        return $this->hasMany(ContentPostMedia::class, 'post_id');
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

    public function tags()
    {
        return $this->morphMany(TagType::class, 'tagable');
    }

    public function menu()
    {
        return $this->morphMany(Menu::class, 'menuable');
    }

    /**
     * Scope
     * =========================================================================
     */
    public function scopeFilterAddonFields($query, $key, $value)
    {
        return $query->where('addon_fields->' . $key, $value);
    }

    public function scopeOrFilterAddonFields($query, $key, $value)
    {
        return $query->orWhere('addon_fields->' . $key, $value);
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

        return $this->cover['filepath'];
    }

    public function getBannerSrcAttribute()
    {
        $banner = config('cmsConfig.website.default.content_banner');
        if (!$this->banner['filepath']) {
            return $banner;
        }

        return $this->banner['filepath'];
    }
}
