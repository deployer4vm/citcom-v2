<?php

namespace App\MainCms\Models\Member;

use App\Models\User;
use App\Traits\Models\LocalizationContent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;

class CompanyCategory extends Model
{
    use HasFactory, SoftDeletes, LocalizationContent;

    protected $langForeignKey = 'category_id';

    protected $guarded = [];

    public function langs()
    {
        return $this->hasMany(CompanyCategoryLang::class, 'category_id');
    }

    public function members()
    {
        return Member::where('category_id', 'LIKE', '%,'.$this->id.',%');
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

    public function getFileSrcAttribute()
    {
        return Storage::url($this->files['icon']);
    }
}
