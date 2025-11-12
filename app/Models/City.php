<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class City extends Model
{
    protected $fillable = [
        'city',
        'pin_code',
        'state_id',
        'created_by',
        'modified_by'
    ];

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }
}