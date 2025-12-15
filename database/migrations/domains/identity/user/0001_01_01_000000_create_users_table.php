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
        Schema::create('users', function (Blueprint $table) {
            $table->uuid('id')->primary()->comment('Unique identifier for the user');
            $table->string('name')->comment('Full name of the user');
            $table->string('email')->unique()->comment('Email address used for login and contact');
            $table->timestamp('email_verified_at')->nullable()->comment('Timestamp when email was verified');
            $table->string('password')->comment('Hashed password');
            $table->rememberToken()->comment('Token for "remember me" functionality');
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary()->comment('User email address');
            $table->string('token')->comment('Password reset token');
            $table->timestamp('created_at')->nullable()->comment('Token creation timestamp');
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary()->comment('Session ID');
            $table->foreignUuid('user_id')->nullable()->index()->comment('ID of the authenticated user');
            $table->string('ip_address', 45)->nullable()->comment('User IP address');
            $table->text('user_agent')->nullable()->comment('User agent string');
            $table->longText('payload')->comment('Session data payload');
            $table->integer('last_activity')->index()->comment('Timestamp of last activity');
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
