<?php

namespace App\Helpers;

use Illuminate\Support\Str;

class SlugHelper
{
    /** Slug unik dari $text pada kolom `slug` model $modelClass; bentrok diberi akhiran -2, -3, dst. */
    public static function unique(string $modelClass, string $text, ?int $ignoreId = null): string
    {
        $base = Str::limit(Str::slug($text), 150, '') ?: 'item';
        $slug = $base;
        $n = 2;

        while ($modelClass::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$n++;
        }

        return $slug;
    }
}
