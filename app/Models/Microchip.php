<?php

/*
 * Copyright (c) 2023.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Microchip extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'number',
        'expiry',
    ];
}
