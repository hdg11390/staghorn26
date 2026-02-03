<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Puppy extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'reg_name',
        'call_name',
        'sire',
        'dame',
        'date_of_birth',
        'colour',
        'sex',
        'microchip',
        'price',
        'deposit_id',
        'hst',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    public function deposit(): BelongsTo
    {
        return $this->belongsTo(Deposit::class);
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(Buyer::class);
    }
}
