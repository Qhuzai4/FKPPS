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
        Schema::create('presentation_reviews', function (Blueprint $table) {
            // 1. Primary Key
            $table->id('review_id');

            // 2. Foreign Keys
            // References the submission being reviewed
            $table->unsignedBigInteger('submission_id');

            // References the reviewer (Lecturer)
            // Updated to string(20) to match your lecturers.lecturerID
            $table->string('reviewer_id', 20);

            // 3. Review Content
            $table->integer('score')->nullable(); // Numerical marks
            $table->text('comments')->nullable(); // Qualitative feedback
            $table->string('recommendation')->nullable(); // e.g., Minor Revision, Major Revision
            $table->timestamp('reviewed_at')->nullable();

            // 4. Relationships
            $table->foreign('submission_id')
                ->references('submission_id')
                ->on('presentation_submissions')
                ->onDelete('cascade');

            $table->foreign('reviewer_id')
                ->references('lecturerID') // Points to the unique lecturer identifier
                ->on('lecturers')
                ->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presentation_reviews');
    }
};
