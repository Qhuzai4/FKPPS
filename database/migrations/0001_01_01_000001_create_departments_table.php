<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations for the Department lookup table.
     */
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
            // Unique identifier for the department (PK) [cite: 215]
            $table->id('departmentID');

            // Abbreviation (e.g., "SE", "CN") - UNIQUE, NOT NULL [cite: 215]
            $table->string('departmentCode', 10)->unique();

            // Full name of the department (e.g., "Software Engineering") [cite: 215]
            $table->string('departmentName', 100);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
