<?php

namespace App\Models\Content;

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

class ContentCategory extends Model
{
    use HasFactory, SoftDeletes, LocalizationContent;

    protected $langForeignKey = 'category_id';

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
        return $this->hasMany(ContentCategoryLang::class, 'category_id');
    }

    public function section()
    {
        return $this->belongsTo(ContentSection::class, 'section_id');
    }

    public function posts()
    {
        return ContentPost::where('category_id', 'LIKE', '%,'.$this->id.',%');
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
        $cover = config('cmsConfig.website.default.content_cover');
        if ($this->cover['filepath']) {
            $cover = Storage::url($this->cover['filepath']);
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
