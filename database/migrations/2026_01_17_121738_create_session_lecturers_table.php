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
        Schema::create('session_lecturer', function (Blueprint $table) {
            $table->id();

            // 1. Link to schedule_sessions table (matches your table name)
            $table->foreignId('schedule_session_id')->constrained('schedule_sessions')->onDelete('cascade');

            // 2. Link to lecturers table (matches string(20) type)
            $table->string('lecturer_id', 20);
            $table->foreign('lecturer_id')->references('lecturerID')->on('lecturers')->onDelete('cascade');

            $table->string('role'); // e.g., Chairman, Examiner 1, Examiner 2
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 3. FIX: Table name must match up() [cite: 2026-01-18]
        Schema::dropIfExists('session_lecturer');
    }
};
