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
        Schema::create('watchlists', function (Blueprint $table) {
            $table->uuid('id')->primary()->comment('Unique identifier for the watchlist');
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete()->comment('Owner of the watchlist');
            $table->string('name')->comment('Name of the watchlist');
            $table->text('description')->nullable()->comment('Description of the watchlist');
            $table->boolean('is_default')->default(false)->comment('Whether this is the default watchlist for the user');
            $table->timestamps();
        });

        Schema::create('watchlist_tickers', function (Blueprint $table) {
            $table->uuid('id')->primary()->comment('Unique identifier for the watchlist item');
            $table->string('symbol')->comment('Ticker symbol');
            $table->foreignUuid('watchlist_id')->nullable()->constrained('watchlists')->onDelete('cascade')->comment('Parent watchlist');
            $table->foreignUuid('ticker_id')->nullable()->constrained('tickers')->onDelete('cascade')->comment('Ticker reference');
            $table->text('notes')->nullable()->comment('User notes for this ticker');
            $table->timestamps();

            $table->unique(['watchlist_id', 'symbol']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('watchlist_tickers');
        Schema::dropIfExists('watchlists');
    }
};
