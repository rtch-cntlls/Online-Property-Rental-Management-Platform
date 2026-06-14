<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 

            $table->string('title'); 
            $table->text('description')->nullable();
            $table->string('type');

            $table->string('full_address');

            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->decimal('price_per_night', 10, 2);
            $table->decimal('cleaning_fee', 10, 2)->nullable();
            $table->decimal('service_fee', 10, 2)->nullable();

            $table->integer('fixed_days')->nullable();
            $table->string('check_in_time')->nullable();
            $table->string('check_out_time')->nullable();

            $table->integer('max_guests');
            $table->integer('bedrooms')->default(0);
            $table->integer('bathrooms')->default(1);
            $table->integer('beds')->default(1);

            $table->json('amenities')->nullable();

            $table->enum('status', ['available', 'occupied', 'suspended'])->default('available');
            $table->text('suspension_note')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
