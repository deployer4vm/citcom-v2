<?php

namespace App\Models\Inquiry;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InquiryForm extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'fields' => 'array',
        'submit_time' => 'datetime'
    ];

    public function inquiry()
    {
        return $this->belongsTo(Inquiry::class, 'inquiry_id');
    }

    public function readBy()
    {
        return $this->belongsTo(User::class, 'read_by');
    }
}
