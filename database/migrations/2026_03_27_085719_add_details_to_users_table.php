<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $blueprint) {
            $blueprint->string('username', 100)->unique()->after('name');
            $blueprint->string('avatar', 500)->nullable()->after('password');
            $blueprint->longText('bio')->nullable();
            $blueprint->enum('status', ['active', 'restricted', 'banned'])->default('active');
            $blueprint->string('phone_number')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $blueprint) {
            $blueprint->dropColumn(['username', 'avatar', 'bio', 'status', 'phone_number']);
        });
    }
};
