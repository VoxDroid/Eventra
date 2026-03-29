<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace Database\Seeders;

use App\Models\Venue;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class VenueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $venues = [
            [
                'name' => 'Tech Hub Conference Center',
                'address' => '123 Innovation St, IT Park',
                'capacity' => 500,
                'status' => 'active',
            ],
            [
                'name' => 'Symphony Hall',
                'address' => '456 melody Ave, Downtown',
                'capacity' => 1200,
                'status' => 'active',
            ],
            [
                'name' => 'City Arena',
                'address' => '789 Stadium Blvd, East Side',
                'capacity' => 5000,
                'status' => 'maintenance',
            ],
        ];

        foreach ($venues as $venue) {
            Venue::updateOrCreate(
                ['slug' => Str::slug($venue['name'])],
                $venue,
            );
        }
    }
}
