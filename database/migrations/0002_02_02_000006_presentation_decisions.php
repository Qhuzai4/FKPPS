<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presentation_decisions', function (Blueprint $table) {
            $table->id('decision_id');
            $table->unsignedBigInteger('submission_id');
            $table->unsignedBigInteger('decided_by');

            $table->string('final_status');
            $table->text('decision_notes')->nullable();
            $table->timestamp('decided_at')->nullable();

            $table->foreign('submission_id')
                  ->references('submission_id')
                  ->on('presentation_submissions')
                  ->onDelete('cascade');

            $table->foreign('decided_by')
                  ->references('userID')
                  ->on('users')
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presentation_decisions');
    }
};
