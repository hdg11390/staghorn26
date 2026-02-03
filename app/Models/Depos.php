<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Number;

class Depos extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'date',
        'amount',
        'colours',
        'sex',
        'status',
        'comments',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'colours' => 'array',

        ];
    }

    public function amountForHumans()
    {
        return Number::currency($this->amount);
    }

    public function puppies(): HasMany
    {
        return $this->hasMany(Puppy::class);
    }
}
