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
        Schema::create('volunteer_hours_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('volunteer_task_assignment_id')
                ->unique('hours_assignment_unique')
                ->constrained()
                ->restrictOnDelete();
            $table->decimal('hours', 5, 2);
            $table->text('notes')->nullable();
            $table->string('status', 24)->default('pending');
            $table->timestamp('submitted_at');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('volunteer_hours_submissions');
    }
};
