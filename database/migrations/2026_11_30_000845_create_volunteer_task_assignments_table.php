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
        Schema::create('volunteer_task_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('volunteer_task_id')->constrained()->restrictOnDelete();
            $table->foreignId('volunteer_profile_id')->constrained()->restrictOnDelete();
            $table->foreignId('assigned_by')->constrained('users')->restrictOnDelete();
            $table->string('status', 32)->default('pending');
            $table->decimal('recommendation_score', 5, 1)->nullable();
            $table->json('score_breakdown')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['volunteer_task_id', 'volunteer_profile_id'], 'task_volunteer_assignment_unique');
            $table->index(['volunteer_profile_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('volunteer_task_assignments');
    }
};
