<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Number;

class Deposit extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'received',
        'amount',
        'colour',
        'sex',
        'status',
        'comment',
    ];

    protected $casts = [
        'received' => 'date',
    ];

    public function amountForHumans()
    {
        return Number::currency($this->amount);
    }

    public function puppies(): HasMany
    {
        return $this->hasMany(Puppy::class);
    }
}
