<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presentation_submissions', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->bigIncrements('submission_id');

            $table->string('title');
            $table->text('abstract');

            // PERMANENT ADDITION: Added directly to the original schema
            $table->string('thesis_file')->nullable();
            $table->string('slides_file')->nullable();

            $table->string('keywords')->nullable();
            $table->string('submission_type');
            $table->string('topic_area');
            $table->string('status')->default('pending');
            $table->timestamp('submitted_at')->nullable();

            // Foreign Key Link to Users
            $table->unsignedBigInteger('submitter_id');
            $table->foreign('submitter_id')
                ->references('userID')
                ->on('users')
                ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presentation_submissions');
    }
};
