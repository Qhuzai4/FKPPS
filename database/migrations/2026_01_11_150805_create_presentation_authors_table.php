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
        Schema::create('presentation_authors', function (Blueprint $table) {
            // 1. Primary Key
            $table->id('author_id');

            // 2. Foreign Key (Referencing the table you just created)
            // Removed the duplicate 'submission_id' declaration
            $table->foreignId('submission_id')
                ->constrained('presentation_submissions', 'submission_id')
                ->onDelete('cascade');

            // 3. Author Details
            $table->string('fullname');
            $table->string('email');

            // Removed duplicate 'affiliation'
            $table->string('affiliation')->nullable();

            $table->boolean('is_presenter')->default(false);
            $table->integer('author_order');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presentation_authors');
    }
};
