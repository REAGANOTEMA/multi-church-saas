<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BibleVerse extends Model
{
    protected $fillable = [
        'church_id', 'translation', 'book', 'chapter', 'verse', 'text', 'explanation', 'language', 'day_of_year',
    ];

    public function scopeForLanguage($query, string $language)
    {
        return $query->where('language', $language);
    }
}
