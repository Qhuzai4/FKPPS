<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations for Module 1: User Management.
     */
    public function up(): void
    {
        // 1. Table User based on SDD Section 2.2.1
        Schema::create('users', function (Blueprint $table) {
            $table->id('userID'); // PRIMARY KEY, AUTO_INCREMENT
            $table->string('username', 50)->unique(); // UNIQUE, NOT NULL
            $table->string('temp_password', 255)->nullable(); // Initial password
            $table->string('new_password', 255)->nullable(); // Empty until first login

            // Defines user access level: 'Student', 'Lecturer', 'Manager'
            $table->enum('role', ['Student', 'Lecturer', 'Manager']);

            // Tracks validation status: 'Pending', 'Active', 'Rejected'
            $table->enum('account_status', ['Pending', 'Active', 'Rejected'])->default('Pending');

            $table->boolean('is_first_login')->default(true); // Flag for password change

            // Standard Laravel security and tracking
            $table->rememberToken();
            $table->timestamps(); // includes created_at
        });

        // 2. Table Password Reset Tokens (Necessary for user information recovery)
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // 3. Table Sessions (Supports concurrently connected users requirement)
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            // Linked to custom userID
            $table->foreignId('user_id')->nullable()->index()->references('userID')->on('users');
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
