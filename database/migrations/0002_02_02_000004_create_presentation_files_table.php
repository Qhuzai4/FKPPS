<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presentation_files', function (Blueprint $table) {
            $table->id('file_id');
            $table->unsignedBigInteger('submission_id');

            $table->string('file_name');
            $table->string('file_path');
            $table->string('file_type');
            $table->bigInteger('file_size_kb');
            $table->timestamp('uploaded_at')->nullable();

            $table->foreign('submission_id')
                  ->references('submission_id')
                  ->on('presentation_submissions')
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presentation_files');
    }
};
