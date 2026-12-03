<?php

namespace App\Models\Banner;

use App\Models\User;
use App\Traits\Models\LocalizationContent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\App;

class Banner extends Model
{
    use HasFactory, SoftDeletes, LocalizationContent;

    protected $langForeignKey = 'banner_id';

    protected $guarded = [];

    protected $casts = [
        'config' => 'array',
        'custom_fields' => 'array',
    ];

    public function langs()
    {
        return $this->hasMany(BannerLang::class, $this->langForeignKey);
    }

    public function files()
    {
        return $this->hasMany(BannerFile::class, 'banner_id');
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
}
