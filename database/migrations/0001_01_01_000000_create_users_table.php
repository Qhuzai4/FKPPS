<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations for User Management Module.
     */
    public function up(): void
    {
        // 1. Users table
        Schema::create('users', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->bigIncrements('userID'); // Primary key

            // Credentials
            $table->string('username', 50)->unique(); // unique username
            $table->string('temp_password', 255)->nullable(); // initial password
            $table->string('new_password', 255)->nullable(); // empty until first login

            // Role and account status
            $table->enum('role', ['Student', 'Lecturer', 'Manager']); // user roles
            $table->enum('account_status', ['Pending', 'Active', 'Rejected'])->default('Pending');

            // First login flag
            $table->boolean('is_first_login')->default(true);

            // Full name
            $table->string('fullname');

            // Laravel standard security and timestamps
            $table->rememberToken();
            $table->timestamps(); // includes created_at & updated_at
        });

        // 2. Password reset tokens table
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // 3. Sessions table
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->constrained('users', 'userID')->onDelete('cascade');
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
        // Drop in reverse order to avoid FK constraint errors
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
