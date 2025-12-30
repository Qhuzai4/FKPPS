<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations for the Program lookup table.
     */
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            // Unique identifier for the program (PK) [cite: 213]
            $table->id('programID');

            // Short code (e.g., "BCS", "MCS") - UNIQUE, NOT NULL [cite: 213]
            $table->string('programCode', 10)->unique();

            // Full name (e.g., "Master of Computer Science") [cite: 213]
            $table->string('programName', 100);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
