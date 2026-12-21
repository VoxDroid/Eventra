<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Technology', 'icon' => 'heroicon-o-cpu-chip', 'color_code' => '#C2410C'],
            ['name' => 'Music', 'icon' => 'heroicon-o-musical-note', 'color_code' => '#1D4ED8'],
            ['name' => 'Sports', 'icon' => 'heroicon-o-trophy', 'color_code' => '#15803D'],
            ['name' => 'Business', 'icon' => 'heroicon-o-briefcase', 'color_code' => '#B45309'],
            ['name' => 'Art', 'icon' => 'heroicon-o-paint-brush', 'color_code' => '#0F766E'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => Str::slug($category['name'])],
                [
                    'name' => $category['name'],
                    'icon' => $category['icon'],
                    'color_code' => $category['color_code'],
                ],
            );
        }
    }
}
