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
        Schema::create('amenity_room', function (Blueprint $table) {
            $table->id();
            
            // Pivot table required columns
            $table->unsignedBigInteger('room_id');
            $table->unsignedBigInteger('amenities_id');

            // Optional extra columns
            $table->decimal('amenity_price', 10, 2)->nullable(); // User-selected/override price
            $table->decimal('total_price', 10, 2)->nullable();   // Room + Amenity total (optional)

            $table->timestamps();

            // Foreign key constraints
            $table->foreign('room_id')->references('id')->on('rooms')->onDelete('cascade');
            $table->foreign('amenities_id')->references('id')->on('amenities')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('amenity_room');
    }
};
