<?php

namespace App\Models\Menu;

use App\Base\Models\ModelLang;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuLang extends ModelLang
{
    use HasFactory;

    protected $guarded = [];

    public $timestamps = false;
}
