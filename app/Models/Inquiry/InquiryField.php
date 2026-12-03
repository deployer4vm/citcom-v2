<?php

namespace App\Models\Inquiry;

use App\Models\User;
use App\Traits\Models\LocalizationContent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\App;

class InquiryField extends Model
{
    use HasFactory, SoftDeletes, LocalizationContent;

    protected $langForeignKey = 'inquiry_field_id';

    protected $guarded = [];

    protected $casts = [
        'data_type' => 'array',
        'properties' => 'array',
        'validation' => 'array',
        'options' => 'array',
    ];

    protected $appends = [
        'validation_convert'
    ];

    public function langs()
    {
        return $this->hasMany(InquiryFieldLang::class, 'inquiry_field_id');
    }

    public function inquiry()
    {
        return $this->belongsTo(Inquiry::class, 'inquiry_id');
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

    public function getValidationConvertAttribute()
    {
        $validations = $this->validation ?? [];

        $setValidations = [];
        foreach ($validations as $key => $value) {
            if ($value) {
                $setValidations[] = $key;
            }
        }

        return $setValidations;
    }
}
