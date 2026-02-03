<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vaccine extends Model
{
    protected $fillable = [
        'name',
        'slug',
    ];

    public function inoculated(): HasMany
    {
        return $this->hasMany(Inoculated::class);
    }
}
