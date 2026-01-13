<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presentation_submissions', function (Blueprint $table) {
            // 1. Primary Key (Don't use both $table->id and bigIncrements)
            $table->id('submission_id');

            // 2. Foreign Key (Must match users.userID)
            $table->unsignedBigInteger('submitter_id');
            $table->foreign('submitter_id')
                ->references('userID')
                ->on('users')
                ->onDelete('cascade');

            // 3. Main Columns (Removed duplicates)
            $table->string('title');
            $table->text('abstract');
            $table->string('keywords')->nullable();
            $table->string('submission_type'); // e.g., Proposal Defense, Pre-Viva
            $table->string('topic_area');
            $table->string('status')->default('pending');
            $table->timestamp('submitted_at')->useCurrent();

            $table->timestamps();
            $table->engine = 'InnoDB';
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presentation_submissions');
    }
};
