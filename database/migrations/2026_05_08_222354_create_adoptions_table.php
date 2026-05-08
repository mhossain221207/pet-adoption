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
        Schema::create('adoptions', function (Blueprint $table) {
            $table->id();

            // Links to the user (the adopter)
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');

            // Links to the pet being adopted
            $table->foreignId('pet_id')
                  ->constrained()
                  ->onDelete('cascade');

            // Tracks the stage of the adoption process
            // Defaulting to 'pending' allows moderators to review it first
            $table->string('status')->default('pending');

            // Optional: Add a field for a short note from the adopter
            $table->text('adoption_reason')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adoptions');
    }
};
