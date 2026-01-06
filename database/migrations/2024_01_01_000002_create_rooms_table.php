<?php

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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->onDelete('cascade');
            $table->string('name'); // e.g., "Deluxe Double Room"
            $table->text('description')->nullable();
            $table->string('room_type'); // Single, Double, Suite, Villa
            $table->integer('max_guests');
            $table->decimal('size_sqm', 8, 2)->nullable(); // Room size in square meters
            $table->string('bed_type'); // e.g., "1 King Bed", "2 Twin Beds"
            $table->decimal('price_per_night', 10, 2);
            $table->integer('total_rooms')->default(1); // Number of this room type
            $table->json('amenities')->nullable(); // WiFi, TV, AC, etc.
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};



