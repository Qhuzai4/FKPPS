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
        Schema::table('examiner_proposals', function (Blueprint $table) {
            // Add the missing column as a foreign key
            $table->unsignedBigInteger('submission_id')->after('proposalID')->nullable();

            // Optional: Link it to the presentations table for data integrity
            $table->foreign('submission_id')
                ->references('submission_id')
                ->on('presentation_submissions')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('examiner_proposals', function (Blueprint $table) {
            //
        });
    }
};
