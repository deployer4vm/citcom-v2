<?php

namespace App\MainCms\Models\Member;

use App\MainCms\Models\City;
use App\MainCms\Models\Province;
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

class Member extends Model
{

    use HasFactory, SoftDeletes, LocalizationContent;

    protected $langForeignKey = 'member_id';

    protected $guarded = [];

    protected $casts = [
        'cover' => 'array',
        'banner' => 'array',
        'config' => 'array',
        'custom_fields' => 'array',
        'seo' => 'array',
        'social_media' => 'array',
        'c_level_others' => 'array'
    ];

    protected $appends = [
        'cover_src',
        'banner_src',
        'file_src'
    ];

    public function langs()
    {
        return $this->hasMany(MemberLang::class, $this->langForeignKey);
    }

    public function category()
    {
        $convert = explode(',', $this->category_id);
        $categories = [];
        foreach ($convert as $key => $value) {
            if ($value) {
                $categories[] = $value;
            }
        }

        return CompanyCategoryLang::whereIn('category_id', $categories)->get();
    }

    public function industry()
    {
        $convert = explode(',', $this->industry_id);
        $industries = [];
        foreach ($convert as $key => $value) {
            if ($value) {
                $industries[] = $value;
            }
        }

        return CompanyIndustryLang::whereIn('industry_id', $industries)->get();
    }
    public function stack()
    {
        $convert = explode(',', $this->stack_id);
        $stacks = [];
        foreach ($convert as $key => $value) {
            if ($value) {
                $stacks[] = $value;
            }
        }

        return CompanyStack::whereIn('id', $stacks)->orderBy('position', 'asc')->get();
    }

    public function stackDetail()
    {
        $stacks = array_map('intval', array_filter(explode(',', $this->stack_id)));

        $companyStacks = CompanyStack::whereIn('id', $stacks)->orderBy('position', 'asc')->get()->groupBy(function ($stack) {
            return $stack->getParent()->name;
        });

        return $companyStacks;
    }

    public function province()
    {
        return $this->belongsTo(Province::class, 'province_id');
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function media()
    {
        return $this->hasMany(MemberMedia::class, 'member_id');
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
        if ($this->cover['filepath']) {
            $cover = Storage::url(config('cmsConfig.system.file.member.path') . $this->cover['filepath']);
        }

        return $cover;
    }

    public function getBannerSrcAttribute()
    {
        $banner = config('cmsConfig.website.default.content_banner');
        if ($this->banner['filepath']) {
            $banner = Storage::url(config('cmsConfig.system.file.member.path') . $this->banner['filepath']);
        }

        return $banner;
    }

    public function getFileSrcAttribute()
    {
        $file = null;
        if ($this->file_compro) {
            $file = Storage::url(config('cmsConfig.system.file.member.path') . $this->file_compro);
        }

        return $file;
    }
}
