<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations for the Lecturer (Staff) profile.
     * Based on SDD Section 2.2.2 [cite: 204]
     */
    public function up(): void
    {
        Schema::create('lecturers', function (Blueprint $table) {
            // The unique staff identification number issued by the university
            $table->string('lecturerID', 20)->primary();

            // Links this staff member to their login credentials
            // References User.userID
            $table->unsignedBigInteger('userID');
            $table->foreign('userID')->references('userID')->on('users')->onDelete('cascade');

            // Identifies which faculty department the staff belongs to
            // References Department.departmentID
            $table->unsignedBigInteger('departmentID');
            $table->foreign('departmentID')->references('departmentID')->on('departments');

            // The full legal name of the staff member
            $table->string('lecturerName', 100);

            // Official university email address for contact
            $table->string('lecturerEmail', 100)->unique();

            // Lecturer type (examiner/supervisor/both)
            $table->enum('lecturerType', ['supervisor', 'examiner', 'both']);

            // Area of research expertise
            $table->string('expertise', 255)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lecturers');
    }
};
