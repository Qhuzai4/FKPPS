<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations for the Student profile.
     */
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            // Unique matriculation number (PK)
            $table->string('studentID', 20)->primary();

            // Foreign Key: Links to the assigned supervisor in the Lecturers table
            $table->string('lecturerID', 20);
            $table->foreign('lecturerID')->references('lecturerID')->on('lecturers');

            // Foreign Key: Links to core User account
            $table->unsignedBigInteger('userID');
            $table->foreign('userID')->references('userID')->on('users')->onDelete('cascade');

            // Foreign Key: Links to the academic program lookup table
            $table->unsignedBigInteger('programID');
            $table->foreign('programID')->references('programID')->on('programs');

            // Student Profile Details
            $table->string('studentName', 100);
            $table->string('studentEmail', 100)->unique();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
