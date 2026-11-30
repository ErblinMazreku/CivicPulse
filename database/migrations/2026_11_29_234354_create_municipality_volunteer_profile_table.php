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
        Schema::create('municipality_volunteer_profile', function (Blueprint $table) {
            $table->foreignId('municipality_id')->constrained()->cascadeOnDelete();
            $table->foreignId('volunteer_profile_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->primary(['municipality_id', 'volunteer_profile_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('municipality_volunteer_profile');
    }
};
