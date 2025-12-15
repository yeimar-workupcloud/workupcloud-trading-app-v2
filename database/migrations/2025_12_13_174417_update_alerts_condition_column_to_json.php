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
        Schema::table('alerts', function (Blueprint $table) {
            // We can't easily convert old string conditions to new JSON structure automatically without a complex script.
            // Since this is a breaking change approved by user, we will drop the old column and add the new one.
            $table->dropColumn('condition');
        });

        Schema::table('alerts', function (Blueprint $table) {
            $table->json('condition')->after('ticker_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('alerts', function (Blueprint $table) {
            $table->dropColumn('condition');
        });

        Schema::table('alerts', function (Blueprint $table) {
            $table->string('condition');
        });
    }
};
