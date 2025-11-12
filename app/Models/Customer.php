<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Customer extends Model
{
    protected $fillable = [
        'customer_code',
        'customer',
        'address',
        'city_id',
        'pin_code',
        'phone_no',
        'email_id',
        'web_address',
        'gstin',
        'pan',
        'payment_terms',
        'contact_person',
        'designation',
        'contact_phone_no',
        'mobile_no',
        'contact_email_id',
        'sms_report',
        'sms_invoice',
        'email_report',
        'email_invoice',
        'created_by',
        'modified_by'
    ];

    protected $casts = [
        'sms_report' => 'boolean',
        'sms_invoice' => 'boolean',
        'email_report' => 'boolean',
        'email_invoice' => 'boolean',
    ];

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }
}