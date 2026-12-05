<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Query\Builder;

class Customer extends Model
{
    protected $fillable = [
        'plan_id',
        'first_name',
        'last_name',
        'mobile',
        'email',
        'password',
    ];

    function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }
}
