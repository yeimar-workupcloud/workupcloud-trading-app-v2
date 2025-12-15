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
        Schema::table('users', function (Blueprint $table) {
            $table->text('two_factor_secret')->after('password')->nullable()->comment('Encrypted 2FA secret key');
            $table->text('two_factor_recovery_codes')->after('two_factor_secret')->nullable()->comment('Encrypted 2FA recovery codes');
            $table->timestamp('two_factor_confirmed_at')->after('two_factor_recovery_codes')->nullable()->comment('Timestamp when 2FA was confirmed');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'two_factor_secret',
                'two_factor_recovery_codes',
                'two_factor_confirmed_at',
            ]);
        });
    }
};
