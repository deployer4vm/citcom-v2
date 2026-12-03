<?php

namespace App\Models\Master\Tags;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TagType extends Model
{
    use HasFactory;

    protected $guarded = [];

    public $timestamps = false;
    
    public function tags()
    {
        return $this->belongsTo(Tag::class, 'tag_id');
    }

    public function tagable()
    {
        return $this->morphTo();
    }
}
