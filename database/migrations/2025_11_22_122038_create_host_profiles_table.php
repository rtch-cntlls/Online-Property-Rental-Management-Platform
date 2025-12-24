<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('host_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->string('full_name');
            $table->string('phone');
            $table->string('address');
            $table->string('birthday')->nullable();
            $table->string('nationality')->nullable();

            $table->string('id_type');
            $table->string('id_number');
            $table->string('id_document');
            $table->string('selfie_with_id')->nullable();

            $table->text('host_bio')->nullable();

            $table->enum('payout_method', ['bank', 'gcash'])->default('gcash');
            $table->string('bank_name')->nullable();
            $table->string('bank_account_number')->nullable();
            $table->string('gcash_number')->nullable();

            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('review_notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('host_profiles');
    }
};
