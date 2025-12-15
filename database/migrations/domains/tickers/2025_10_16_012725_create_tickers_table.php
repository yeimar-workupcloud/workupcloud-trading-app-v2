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
        Schema::create('tickers', function (Blueprint $table) {
            $table->uuid('id')->primary()->comment('Unique identifier for the ticker');
            $table->string('symbol', 10)->unique()->index()->comment('Stock symbol (e.g., AAPL)');
            $table->string('name')->comment('Company name');
            $table->string('exchange')->default('NASDAQ')->comment('Stock exchange code');
            $table->decimal('current_price', 10, 2)->nullable()->comment('Current stock price');
            $table->decimal('change_percent', 5, 2)->nullable()->comment('Percentage price change from previous close');
            $table->timestamp('last_updated')->nullable()->comment('Timestamp of the last price update');
            $table->string('volume', 50)->nullable()->after('change_percent')->comment('Trading volume');
            $table->decimal('day_low', 15, 4)->nullable()->after('volume')->comment('Lowest price of the day');
            $table->decimal('day_high', 15, 4)->nullable()->after('day_low')->comment('Highest price of the day');
            $table->json('sparkline_data')->nullable()->after('day_high')->comment('JSON array for sparkline chart data');

            // Company profile information
            $table->text('description')->nullable()->after('name')->comment('Company description');
            $table->string('sector', 100)->nullable()->after('description')->comment('Company sector');
            $table->string('industry', 100)->nullable()->after('sector')->comment('Company industry');
            $table->string('ceo', 255)->nullable()->after('industry')->comment('CEO name');
            $table->string('website', 255)->nullable()->after('ceo')->comment('Company website URL');
            $table->text('headquarters')->nullable()->after('website')->comment('Company headquarters address');
            $table->integer('employees')->nullable()->after('headquarters')->comment('Number of employees');
            $table->integer('founded')->nullable()->after('employees')->comment('Year company was founded');
            $table->string('logo', 500)->nullable()->after('founded')->comment('Company logo URL');

            // Financial metrics
            $table->decimal('market_cap', 20, 2)->nullable()->after('logo')->comment('Market capitalization');
            $table->decimal('pe_ratio', 10, 4)->nullable()->after('market_cap')->comment('Price-to-Earnings ratio');
            $table->decimal('dividend_yield', 8, 4)->nullable()->after('pe_ratio')->comment('Dividend yield percentage');
            $table->decimal('beta', 8, 4)->nullable()->after('dividend_yield')->comment('Beta coefficient');

            // Quote fields - Price information
            $table->decimal('close_price', 15, 4)->nullable()->after('current_price')->comment('Previous day closing price');
            $table->decimal('open_price', 15, 4)->nullable()->after('close_price')->comment('Day opening price');
            $table->decimal('net_change', 15, 4)->nullable()->after('change_percent')->comment('Net change in absolute value');
            $table->decimal('mark_price', 15, 4)->nullable()->after('open_price')->comment('Mark price (important for options and ETFs)');

            // Bid/Ask spread - Important for trading
            $table->decimal('bid_price', 15, 4)->nullable()->after('mark_price')->comment('Current bid price');
            $table->decimal('ask_price', 15, 4)->nullable()->after('bid_price')->comment('Current ask price');

            // 52-week range - Important for technical analysis
            $table->decimal('week52_high', 15, 4)->nullable()->after('day_high')->comment('52-week high price');
            $table->decimal('week52_low', 15, 4)->nullable()->after('week52_high')->comment('52-week low price');

            // Market status and post-market data
            $table->string('security_status', 20)->nullable()->after('week52_low')->comment('Security status (Normal, Closed, Unknown)');
            $table->decimal('post_market_change', 15, 4)->nullable()->after('security_status')->comment('Post-market change');
            $table->decimal('post_market_change_percent', 8, 4)->nullable()->after('post_market_change')->comment('Post-market change percentage');

            // Reference fields - Trading information
            $table->string('cusip', 20)->nullable()->after('exchange')->comment('CUSIP identifier');
            $table->boolean('is_hard_to_borrow')->nullable()->after('cusip')->comment('Whether the security is hard to borrow');
            $table->boolean('is_shortable')->nullable()->after('is_hard_to_borrow')->comment('Whether the security can be shorted');
            $table->boolean('is_tradable')->nullable()->after('is_shortable')->comment('Whether the security is tradable');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickers');
    }
};
