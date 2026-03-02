<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booksread extends Model
{
    use HasFactory;

    const TABLE = 'booksread';

    protected $table = self::TABLE;

    protected $fillable = [
        'title',
        'author',
        'publish',
        'pages',
        'publisher',
        'media',
        'start_date',
        'finish_date',
        'series',
        'goodreads',
    ];

    protected $casts = [
        'publish' => 'date',
        'start_date' => 'date',
        'finish_date' => 'date',
    ];

    public static function search($search)
    {
        return empty($search) ? static::query()
            : static::query()->where('id', 'like', '%'.$search.'%')
                ->orWhere('title', 'like', '%'.$search.'%')
                ->orWhere('author', 'like', '%'.$search.'%')
                ->orWhere('series', 'like', '%'.$search.'%');
    }
}
