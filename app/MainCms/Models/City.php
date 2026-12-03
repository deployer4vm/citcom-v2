<?php

namespace App\MainCms\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    use HasFactory;

    protected $table = 'regional_cities';
    
    protected $guarded = [];

    public $timestamps = false;
}
