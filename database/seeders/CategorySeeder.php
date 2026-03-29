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
            ['name' => 'Technology', 'icon' => 'heroicon-o-cpu-chip'],
            ['name' => 'Music', 'icon' => 'heroicon-o-musical-note'],
            ['name' => 'Sports', 'icon' => 'heroicon-o-trophy'],
            ['name' => 'Business', 'icon' => 'heroicon-o-briefcase'],
            ['name' => 'Art', 'icon' => 'heroicon-o-paint-brush'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => Str::slug($category['name'])],
                ['name' => $category['name'], 'icon' => $category['icon']],
            );
        }
    }
}
