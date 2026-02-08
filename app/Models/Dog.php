<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Dog extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'callName',
        'regName',
        'slug',
        'mped_id',
        'fped_id',
        'clearances',
        'birthday',
        'pedigree',
        'pic',
        'wpage',
        'dogstat',
        'colour',
        'sex',
        'blurb',
    ];

    protected $casts = [
        'birthday' => 'date',
    ];

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::creating(function (Dog $dog) {
            if (empty($dog->slug)) {
                $dog->slug = Str::slug($dog->callName);
            }
        });

        static::updating(function (Dog $dog) {
            // Optional: Update slug when callName changes
            if ($dog->isDirty('callName') && !$dog->isDirty('slug')) {
                $dog->slug = Str::slug($dog->callName);
            }
        });
    }

    public function mped(): BelongsTo
    {
        return $this->belongsTo(Mped::class);
    }

    public function fped(): BelongsTo
    {
        return $this->belongsTo(Fped::class);
    }

    public static function search($search)
    {
        return empty($search) ? static::query()
            : static::query()->where('id', 'like', '%'.$search.'%')
                ->orWhere('callName', 'like', '%'.$search.'%')
                ->orWhere('regName', 'like', '%'.$search.'%');
    }
}
