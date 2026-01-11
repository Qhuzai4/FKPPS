<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id('evaluation_id');
            $table->unsignedBigInteger('submission_id');
            $table->unsignedBigInteger('examiner_id');

            $table->integer('score')->nullable();
            $table->text('comments')->nullable();
            $table->date('evaluation_date')->nullable();

            $table->foreign('submission_id')
                  ->references('submission_id')
                  ->on('presentation_submissions')
                  ->onDelete('cascade');

            $table->foreign('examiner_id')
                  ->references('userID')
                  ->on('users')
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
