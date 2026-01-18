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
            $table->foreignId('sessionid')->constrained('schedule_session');
            $table->foreignId('lecturerid')->constrained('lecturer');
            $table->string('role');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('session_lecturers');
    }
};