<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApiLog extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'params' => 'json',
        'headers' => 'json',
        'body' => 'json',
        'response_headers' => 'json',
        'response_body' => 'json',
        'request_send' => 'datetime',
        'response_received' => 'datetime',
    ];
}
