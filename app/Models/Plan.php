<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Plan extends Model
{
    protected $fillable = [
        'title',
        'type',
        'status',
    ];

    function customers(): BelongsToMany
    {
        return $this->belongsToMany(Customer::class);
    }
}
