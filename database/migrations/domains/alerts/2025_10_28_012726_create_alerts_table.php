<?php

declare(strict_types=1);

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
        Schema::create('alerts', function (Blueprint $table) {
            $table->uuid('id')->primary()->comment('Unique identifier for the alert');
            $table->foreignUuid('user_id')->constrained()->onDelete('cascade')->comment('Owner of the alert');
            $table->foreignUuid('watchlist_id')->nullable()->constrained('watchlists')->onDelete('cascade')->comment('Associated watchlist (optional)');
            $table->foreignUuid('ticker_id')->nullable()->constrained('tickers')->onDelete('cascade')->comment('Associated ticker (optional)');
            $table->string('condition')->comment('Alert condition (e.g. price > 150)');
            $table->enum('notification_type', ['EMAIL', 'PUSH', 'SMS'])->default('EMAIL')->comment('Notification channel');
            $table->enum('status', ['ACTIVE', 'INACTIVE', 'TRIGGERED'])->default('ACTIVE')->comment('Current alert status');
            $table->timestamp('last_triggered')->nullable()->comment('Timestamp of last trigger event');
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['ticker_id', 'status']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alerts');
    }
};
