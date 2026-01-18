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
        Schema::create('presentation_schedules', function (Blueprint $table) {
            $table->id('scheduleID');
            $table->unsignedBigInteger('userID')->nullable();
            $table->string('type');
            $table->date('date');
            $table->time('time');
            $table->string('venue');
            $table->timestamps();

            $table->foreign('userID')->references('userID')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presentation_schedules');
    }
};
