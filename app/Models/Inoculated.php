<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Inoculated extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'callName',
        'vaccine_id',
        'dateGiven',
        'duration',
        'dateDue',
    ];

    protected function casts(): array
    {
        return [
            'dateGiven' => 'date',
            'dateDue' => 'date',
        ];
    }

    public function setdateDueAttribute()
    {

        if (($this->duration) == 3) {
            $this->attributes['dateDue'] = \Carbon\Carbon::parse($this->dateGiven)->addYear(3)->format('Y-m-d');
        }

        if (($this->duration) == 2) {
            $this->attributes['dateDue'] = \Carbon\Carbon::parse($this->dateGiven)->addYear(1)->format('Y-m-d');
        }

        if (($this->duration) == 1) {
            $this->attributes['dateDue'] = \Carbon\Carbon::parse($this->dateGiven)->addWeek(4)->format('Y-m-d');
        }

    }

    public function vaccine(): BelongsTo
    {
        return $this->belongsTo(Vaccine::class);
    }
}
