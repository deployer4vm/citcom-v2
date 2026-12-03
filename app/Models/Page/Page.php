<?php

namespace App\Models\Page;

use App\Models\Master\Tags\TagType;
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

class Page extends Model
{
    use HasFactory, SoftDeletes, LocalizationContent;

    protected $langForeignKey = 'page_id';

    protected $guarded = [];

    protected $casts = [
        'cover' => 'array',
        'banner' => 'array',
        'config' => 'array',
        'seo' => 'array',
        'custom_fields' => 'array'
    ];

    protected $appends = [
        'slug_child',
        'cover_src',
        'banner_src'
    ];

    public function langs()
    {
        return $this->hasMany(PageLang::class, 'page_id');
    }

    public function childs()
    {
        return $this->hasMany(Page::class, 'parent', 'id');
    }

    public function childRecursive()
    {
        return $this->childs()->with('childs');
    }

    public function getParent()
    {
        return $this->firstWhere('id', $this->parent);
    }

    public function media()
    {
        return $this->hasMany(PageMedia::class, 'page_id');
    }

    public function template()
    {
        return $this->belongsTo(Template::class, 'template_id');
    }

    public function templateChild()
    {
        return $this->belongsTo(Template::class, 'template_child_id');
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

    public function tags()
    {
        return $this->morphMany(TagType::class, 'tagable');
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

    public function getSlugChildAttribute()
    {
        $path = [];
        $slug = '';

        if (!empty($this->parent_path)) {
            $ids = array_filter(explode(',', $this->parent_path), function ($value) {
                return !empty($value);
            });

            if (!empty($ids)) {
                foreach ($this->whereIn('id', $ids)->get() as $key => $value) {
                    $path[$key] = $value['slug'];
                }

                $getSlug = implode('/', $path);
                $slug = $getSlug . '/' . $this->slug;
            }
        }

        return $slug;
    }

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

    // Scopes
    public function scopeFilterByParentId($query, $parentId, $onlyDirectChildren = false)
    {
        if ($onlyDirectChildren) {
            return $query->where('parent', $parentId);
        }

        return $query->where('parent', $parentId)->orWhere('parent_path', 'like', '%,' . $parentId . ',%');
    }

    public function scopeOrderByPosition($query)
    {
        return $query->orderByRaw("
            CASE
                WHEN position LIKE '%,%' THEN CAST(SUBSTRING_INDEX(position, ',', 1) AS UNSIGNED)
                ELSE CAST(position AS UNSIGNED)
            END
        ")
            ->orderByRaw("
            CASE
                WHEN position LIKE '%,%' THEN CAST(SUBSTRING_INDEX(position, ',', -1) AS UNSIGNED)
                ELSE 0
            END
        ");
    }
}
