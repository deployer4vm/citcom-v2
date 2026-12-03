<?php

namespace App\Base\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

abstract class ModelLang extends Model
{
    protected $primaryKey = null;

    public $incrementing = false;

    public $timestamps = false;
}
