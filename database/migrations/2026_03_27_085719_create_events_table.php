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
        Schema::create('events', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->string('title');
            $blueprint->string('slug')->unique();
            $blueprint->longText('content')->nullable();
            $blueprint->foreignId('category_id')->constrained()->cascadeOnDelete();
            $blueprint->foreignId('venue_id')->constrained()->cascadeOnDelete();
            $blueprint->datetime('start_date');
            $blueprint->datetime('end_date')->nullable();
            $blueprint->integer('capacity')->default(0);
            $blueprint->enum('status', ['pending', 'approved', 'denied', 'cancelled'])->default('pending');
            $blueprint->text('reason')->nullable(); // For denial or cancellation
            $blueprint->foreignId('user_id')->constrained()->cascadeOnDelete(); // Organizer
            $blueprint->timestamps();
            $blueprint->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
