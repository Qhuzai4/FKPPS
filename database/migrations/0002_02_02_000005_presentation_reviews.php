<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presentation_reviews', function (Blueprint $table) {
            $table->id('review_id');
            $table->unsignedBigInteger('submission_id');
            $table->unsignedBigInteger('reviewer_id');

            $table->integer('score')->nullable();
            $table->text('comments')->nullable();
            $table->string('recommendation')->nullable();
            $table->timestamp('reviewed_at')->nullable();

            $table->foreign('submission_id')
                  ->references('submission_id')
                  ->on('presentation_submissions')
                  ->onDelete('cascade');

            $table->foreign('reviewer_id')
                  ->references('userID')
                  ->on('users')
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presentation_reviews');
    }
};
