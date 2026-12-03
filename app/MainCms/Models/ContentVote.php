<?php

namespace App\MainCms\Models;

use Illuminate\Database\Eloquent\Model;

class ContentVote extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['section_id', 'post_id', 'member_id', 'user_id'];
}
