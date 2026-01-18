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
        Schema::create('examiner_proposals', function (Blueprint $table) {
            $table->id('proposalID');

            // PERMANENT ADDITION: Link to Module 1 Submissions
            $table->unsignedBigInteger('submission_id');

            $table->string('lecturerID', 20);

            // Link to Module 3 Schedule Slots
            $table->unsignedBigInteger('scheduleID');

            $table->enum('status', ['Pending', 'Approved', 'Rejected'])->default('Pending');
            $table->timestamps();

            // Foreign key for Submissions
            $table->foreign('submission_id')
                ->references('submission_id')
                ->on('presentation_submissions')
                ->onDelete('cascade');

            // Foreign key for Lecturers
            $table->foreign('lecturerID')
                ->references('lecturerID')
                ->on('lecturers')
                ->onDelete('cascade');

            // Foreign key for Schedules
            $table->foreign('scheduleID')
                ->references('scheduleID')
                ->on('presentation_schedules')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('examiner_proposals');
    }
};
