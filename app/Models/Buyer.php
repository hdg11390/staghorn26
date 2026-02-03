<?php

/*
 * Copyright (c) 2023.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Buyer extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'address',
        'city',
        'province',
        'country',
        'postal_code',
        'telephone',
        'puppies_id',
        'contract',
        'registration',
        'non_breeding',
    ];

    public function puppies(): BelongsTo
    {
        return $this->belongsTo(Puppy::class);
    }
}
