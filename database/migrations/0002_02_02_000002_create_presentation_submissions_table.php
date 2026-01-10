<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('presentation_submissions', function (Blueprint $table) {
            $table->id('submission_id');
            $table->foreignId('submitter_id')->constrained('users', 'user_id');
            $table->string('title');
            $table->text('abstract');
            $table->string('keywords');
            $table->string('submission_type');
            $table->string('topic_area');
            $table->string('status');
            $table->timestamp('submitted_at')->useCurrent();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('presentation_submissions'); }
};