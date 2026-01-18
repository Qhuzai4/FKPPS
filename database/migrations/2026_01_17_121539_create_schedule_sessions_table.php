<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('schedule_sessions', function (Blueprint $table) {
        $table->id();
        $table->string('type');                  // e.g., 'document', 'pre-viva'
        $table->date('date');
        $table->time('start_time');
        $table->time('end_time');
        $table->foreignId('venue_id')->constrained()->onDelete('cascade');  // link to venue
        $table->foreignId('lecturer_id')->constrained()->onDelete('cascade'); // lecturer
        $table->string('lecturer_role'); // supervisor/examiner
        $table->string('status')->default('pending');
        $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};