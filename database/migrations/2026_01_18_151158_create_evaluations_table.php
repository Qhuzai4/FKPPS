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
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id('evaluation_id');
            $table->unsignedBigInteger('submission_id');

            // PERMANENT ADDITION: Links the evaluation to a specific Module 3 schedule slot
            $table->unsignedBigInteger('schedule_id')->nullable();

            $table->string('examiner_id', 20);
            $table->string('status')->default('Pending');
            $table->json('marking_data')->nullable(); // Stores PD-01 or PV-01 results
            $table->text('comments')->nullable();
            $table->date('evaluation_date')->nullable();

            // Foreign keys linking Module 4 to Module 1, 2, and 3
            $table->foreign('submission_id')->references('submission_id')->on('presentation_submissions')->onDelete('cascade');
            $table->foreign('examiner_id')->references('lecturerID')->on('lecturers')->onDelete('cascade');

            // PERMANENT RELATIONSHIP: Link to the presentation_schedules table
            $table->foreign('schedule_id')->references('scheduleID')->on('presentation_schedules')->onDelete('set null');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
