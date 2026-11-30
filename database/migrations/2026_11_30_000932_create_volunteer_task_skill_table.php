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
        Schema::create('volunteer_task_skill', function (Blueprint $table) {
            $table->foreignId('volunteer_task_id')->constrained()->cascadeOnDelete();
            $table->foreignId('volunteer_skill_id')->constrained()->restrictOnDelete();
            $table->timestamps();

            $table->primary(['volunteer_task_id', 'volunteer_skill_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('volunteer_task_skill');
    }
};
