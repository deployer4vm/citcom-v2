<?php

namespace App\Models\Master\Tags;

use App\Models\User;
use App\Traits\Models\LocalizationContent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\App;

class Tag extends Model
{
    use HasFactory, SoftDeletes, LocalizationContent;

    protected $langForeignKey = 'tag_id';

    protected $guarded = [];

    public function langs()
    {
        return $this->hasMany(TagLang::class, 'tag_id');
    }

    public function types()
    {
        return $this->hasMany(TagType::class, 'tag_id');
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
