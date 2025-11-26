<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('room_types', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Single, Double, Suite, Deluxe
            $table->text('description')->nullable();
            $table->decimal('base_price', 10, 2); // Base price per night
            $table->integer('capacity'); // Max number of guests
            $table->json('amenities')->nullable(); // WiFi, TV, AC, etc.
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('room_types');
    }
};
