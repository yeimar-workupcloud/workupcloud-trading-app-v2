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
        Schema::create('ticker_prices', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('ticker_id')->index();
            $table->string('symbol', 10)->index()->comment('Ticker symbol for quick lookups');
            $table->timestamp('price_date')->index()->comment('Date/time of the price data');
            $table->decimal('open', 15, 4)->nullable()->comment('Opening price');
            $table->decimal('high', 15, 4)->nullable()->comment('Highest price');
            $table->decimal('low', 15, 4)->nullable()->comment('Lowest price');
            $table->decimal('close', 15, 4)->nullable()->comment('Closing price');
            $table->bigInteger('volume')->nullable()->comment('Trading volume');
            $table->string('resolution', 10)->default('D')->comment('Resolution: D (daily), 1 (1min), 5 (5min), etc.');
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('ticker_id')
                ->references('id')
                ->on('tickers')
                ->onDelete('cascade');

            // Indexes for performance
            $table->index(['ticker_id', 'price_date']);
            $table->index(['symbol', 'price_date']);
            $table->index(['symbol', 'resolution', 'price_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticker_prices');
    }
};
