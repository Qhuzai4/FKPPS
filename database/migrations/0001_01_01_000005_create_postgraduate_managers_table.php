<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations for the Postgraduate Manager profile.
     */
    public function up(): void
    {
        Schema::create('postgraduate_managers', function (Blueprint $table) {
            // Unique identifier for the manager (PK) [cite: 147]
            $table->id('managerID');

            // Foreign Key: Links this manager to their login credentials [cite: 132, 134]
            // References User.userID [cite: 134, 203]
            $table->unsignedBigInteger('userID');
            $table->foreign('userID')->references('userID')->on('users')->onDelete('cascade');

            // Profile Information [cite: 148]
            $table->string('managerName', 100); // Full legal name [cite: 148]
            $table->string('managerEmail', 100)->unique(); // Official contact email [cite: 148]

            $table->timestamps(); // Tracks record creation and updates
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('postgraduate_managers');
    }
};
