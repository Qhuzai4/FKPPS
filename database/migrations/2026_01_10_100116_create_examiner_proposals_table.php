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
            $table->string('lecturerID', 20);
            $table->unsignedBigInteger('scheduleID');
            $table->enum('status', ['Pending', 'Approved', 'Rejected'])->default('Pending');
            $table->timestamps();

            // Standard foreign key declaration
            $table->foreign('lecturerID')
                ->references('lecturerID')
                ->on('lecturers')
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
