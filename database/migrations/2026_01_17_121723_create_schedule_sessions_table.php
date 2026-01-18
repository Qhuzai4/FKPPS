<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('schedule_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');

            // Reference to venues (standard id link) [cite: 2026-01-18]
            $table->foreignId('venue_id')->constrained('venues')->onDelete('cascade');

            // FIX: Data type MUST be string(20) to match lecturers.lecturerID [cite: 2026-01-18]
            $table->string('lecturer_id', 20);

            $table->string('lecturer_role');
            $table->string('status')->default('pending');
            $table->timestamps();

            // FIX: Define the foreign key manually since we are referencing a string primary key [cite: 2026-01-18]
            $table->foreign('lecturer_id')
                ->references('lecturerID')
                ->on('lecturers')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        // FIX: Renamed from 'schedules' to match the 'up' method [cite: 2026-01-18]
        Schema::dropIfExists('schedule_sessions');
    }
};
