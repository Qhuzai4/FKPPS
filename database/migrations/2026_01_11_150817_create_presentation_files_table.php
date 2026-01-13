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
        Schema::create('presentation_files', function (Blueprint $table) {
            // 1. Primary Key
            $table->id('file_id');

            // 2. Foreign Key (Referencing the submission)
            // Removed duplicate 'submission_id' definitions
            $table->foreignId('submission_id')
                ->constrained('presentation_submissions', 'submission_id')
                ->onDelete('cascade');

            // 3. File Metadata
            $table->string('file_name'); // Original name (e.g., Thesis_Draft.pdf)
            $table->string('file_path'); // Path in storage (e.g., submissions/abc.pdf)
            $table->string('file_type'); // MIME type (e.g., application/pdf)

            // Fixed duplicate 'file_size_kb' by keeping one bigInteger
            $table->bigInteger('file_size_kb');

            // Fixed duplicate 'uploaded_at'
            $table->timestamp('uploaded_at')->useCurrent();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presentation_files');
    }
};
