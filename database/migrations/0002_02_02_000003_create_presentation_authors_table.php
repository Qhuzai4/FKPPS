<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('presentation_authors', function (Blueprint $table) {
            $table->id('author_id');
            $table->foreignId('submission_id')->constrained('presentation_submissions', 'submission_id')->onDelete('cascade');
            $table->string('fullname');
            $table->string('email');
            $table->string('affiliation');
            $table->boolean('is_presenter')->default(false);
            $table->integer('author_order');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('presentation_authors'); }
};