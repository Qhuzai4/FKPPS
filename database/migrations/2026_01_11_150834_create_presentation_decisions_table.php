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
        Schema::create('presentation_decisions', function (Blueprint $table) {
            // 1. Primary Key
            $table->id('decision_id');

            // 2. Foreign Keys
            $table->unsignedBigInteger('submission_id');

            // The person making the final call (Manager or Chairman)
            $table->unsignedBigInteger('decided_by');

            // 3. Decision Details
            // e.g., Pass, Pass with Minor, Pass with Major, Fail
            $table->string('final_status');
            $table->text('decision_notes')->nullable();
            $table->timestamp('decided_at')->nullable();

            // 4. Relationships
            $table->foreign('submission_id')
                ->references('submission_id')
                ->on('presentation_submissions')
                ->onDelete('cascade');

            $table->foreign('decided_by')
                ->references('userID')
                ->on('users')
                ->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presentation_decisions');
    }
};
