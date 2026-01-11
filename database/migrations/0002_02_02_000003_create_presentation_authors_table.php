<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presentation_authors', function (Blueprint $table) {
            $table->id('author_id');
            $table->unsignedBigInteger('submission_id');

            $table->string('fullname');
            $table->string('email');
            $table->string('affiliation')->nullable();
            $table->boolean('is_presenter')->default(false);
            $table->integer('author_order');

            $table->foreign('submission_id')
                  ->references('submission_id')
                  ->on('presentation_submissions')
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presentation_authors');
    }
};
