<?php

namespace App\Models\Inquiry;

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

class Inquiry extends Model
{
    use HasFactory, SoftDeletes, LocalizationContent;

    protected $langForeignKey = 'inquiry_id';

    protected $table = 'inquiries';
    protected $guarded = [];

    protected $casts = [
        'cover' => 'array',
        'banner' => 'array',
        'email' => 'array',
        'config' => 'array',
        'custom_fields' => 'array',
        'seo' => 'array',
    ];

    protected $appends = [
        'cover_src',
        'banner_src',
        'mail_convert'
    ];

    public function langs()
    {
        return $this->hasMany(InquiryLang::class, 'inquiry_id');
    }

    public function fields()
    {
        return $this->hasMany(InquiryField::class, 'inquiry_id');
    }

    public function forms()
    {
        return $this->hasMany(InquiryForm::class, 'inquiry_id');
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

    public function getMailConvertAttribute()
    {
        $mail = $this->email;
        if (is_array($mail)) {
            $mail = implode(', ', $mail).',';
        }

        return $mail;
    }
}
