<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mped extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'callName',
        'regName',
        'sire',
        'dame',
        'sFather',
        'sMother',
        'dFather',
        'dMother',
        'sfFather',
        'sfMother',
        'smFather',
        'smMother',
        'dfFather',
        'dfMother',
        'dmFather',
        'dmMother',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function dogs(): HasMany
    {
        return $this->hasMany(Dog::class, 'mped_id');
    }

    public function scopeSearch($query, $value)
    {
        $query->where('callName', 'like', "%{$value}%")
            ->orWhere('regName', 'like', "%{$value}%");
    }
}
