<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Duration extends Model
{
    protected $fillable = [
        'name',
    ];

    public function inoculated(): HasMany
    {
        return $this->hasMany(Inoculated::class);
    }
}
