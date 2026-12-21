<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Helpers;

use Illuminate\Support\Str;

class SlugGenerator
{
    /**
     * Generate a unique slug for a given model and text.
     */
    public function generate(string $text, string $modelClass, string $column = 'slug'): string
    {
        $slug = Str::slug($text);
        if (empty($slug)) {
            $slug = 'unnamed';
        }

        // Truncate to 255 characters (database column limit)
        $slug = \substr($slug, 0, 255);

        $originalSlug = $slug;
        $count = 2;

        while ($modelClass::where($column, $slug)->exists()) {
            $suffix = "-{$count}";
            $slug = \substr($originalSlug, 0, 255 - \strlen($suffix)).$suffix;
            $count++;
        }

        return $slug;
    }
}
