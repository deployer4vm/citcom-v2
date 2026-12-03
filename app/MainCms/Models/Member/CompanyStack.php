<?php

namespace App\MainCms\Models\Member;

use App\Models\User;
use App\Traits\Models\LocalizationContent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\App;

class CompanyStack extends Model
{
    use HasFactory, SoftDeletes, LocalizationContent;
    protected $guarded = [];

    public function members()
    {
        return Member::where('stack_id', 'LIKE', '%,'.$this->id.',%');
    }

    public function childs()
    {
        return $this->hasMany(CompanyStack::class, 'parent', 'id');
    }

    public function childRecursive()
    {
        return $this->childs()->with('childs');
    }

    public function getParent()
    {
        return $this->firstWhere('id', $this->parent);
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
