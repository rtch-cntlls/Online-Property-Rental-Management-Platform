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
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name')->default('E-Rent');
            $table->string('site_logo')->nullable();
            $table->string('favicon')->nullable();
            $table->text('tagline')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->string('default_timezone')->default('Asia/Manila');
            $table->string('default_currency')->default('PHP');
            $table->boolean('enable_email_notifications')->default(true);
            $table->boolean('enable_sms_notifications')->default(false);
            $table->text('maintenance_message')->nullable();
            $table->boolean('maintenance_mode')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
