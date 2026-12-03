<?php

namespace App\Models\Widget;

use App\Models\User;
use App\Traits\Models\LocalizationContent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;

class Widget extends Model
{
    use HasFactory, SoftDeletes, LocalizationContent;

    protected $langForeignKey = 'widget_id';

    protected $guarded = [];

    protected $casts = [
        'content' => 'array',
        'config' => 'array',
        'custom_fields' => 'array',
    ];

    protected $appends = [
        'image_src'
    ];

    public function moduleable()
    {
        return $this->morphTo();
    }

    public function langs()
    {
        return $this->hasMany(WidgetLang::class, 'widget_id');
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

     public function widgets()
     {
         return $this->morphMany(Widget::class, 'moduleable');
     }

    /**
     * Attributes
     * =========================================================================
     */

    public function getImageSrcAttribute()
    {
        $image = config('cmsConfig.website.default.content_cover');
        if (isset($this->content['image']['filepath']) && $this->content['image']['filepath']) {
            $image = Storage::url($this->content['image']['filepath']);
        }

        return $image;
    }
}
