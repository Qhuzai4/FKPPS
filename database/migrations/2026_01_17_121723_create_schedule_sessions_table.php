<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('schedule_sessions', function (Blueprint $table) {
            $table->id();

            // PERMANENT ADDITION: Link to Module 1 Submissions
            $table->unsignedBigInteger('submission_id')->nullable();

            $table->string('type');
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');

            // Reference to venues
            $table->foreignId('venue_id')->constrained('venues')->onDelete('cascade');

            // Reference to lecturers (string type to match lecturerID)
            $table->string('lecturer_id', 20);

            $table->string('lecturer_role');
            $table->string('status')->default('pending');
            $table->timestamps();

            // Foreign Key: Submission
            $table->foreign('submission_id')
                ->references('submission_id')
                ->on('presentation_submissions')
                ->onDelete('cascade');

            // Foreign Key: Lecturer
            $table->foreign('lecturer_id')
                ->references('lecturerID')
                ->on('lecturers')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedule_sessions');
    }
};
