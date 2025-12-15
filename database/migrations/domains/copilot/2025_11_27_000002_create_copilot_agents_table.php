<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('copilot_agents', function (Blueprint $table) {
            $table->uuid('id')->primary()->comment('Unique identifier for the agent');
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete()->comment('Owner of the agent');

            // Identity & Config
            $table->string('name')->comment('Name of the agent');
            $table->text('description')->nullable()->comment('Detailed description of agent strategy');
            $table->enum('type', ['market_researcher', 'strategy_trader', 'risk_guardian'])->comment('Agent type/role');
            $table->enum('risk_level', ['low', 'medium', 'high'])->default('medium')->comment('Risk tolerance level');
            $table->enum('status', ['active', 'paused', 'stopped', 'training'])->default('active')->comment('Administrative status');
            $table->enum('current_status', ['idle', 'running', 'error'])->default('idle')->comment('Operational status');
            $table->boolean('is_dry_run')->default(true)->comment('If true, actions are simulated');

            // Strategy Logic & Memory
            $table->text('strategy_prompt')->nullable()->comment('AI instructions/prompt for the agent');
            $table->json('tickers')->nullable()->comment('Array of tickers monitored by this agent');
            $table->json('state')->nullable()->comment('Agent memory/state');

            // Financial State (Snapshot - Nullable for non-traders)
            $table->decimal('initial_capital', 15, 2)->nullable()->comment('Starting capital allocation');
            $table->decimal('current_capital', 15, 2)->nullable()->comment('Current capital (equity)');
            $table->decimal('total_profit', 15, 2)->default(0)->comment('Total realized profit');
            $table->decimal('high_water_mark', 15, 2)->nullable()->comment('Peak capital value achieved');

            // Performance Metrics
            $table->integer('trades_count')->default(0)->comment('Total number of trades executed');
            $table->decimal('win_rate', 5, 2)->default(0)->comment('Win rate percentage (0-100)');
            $table->decimal('sharpe_ratio', 8, 4)->nullable()->comment('Sharpe ratio for risk-adjusted return');
            $table->decimal('max_drawdown', 5, 2)->default(0)->comment('Maximum drawdown percentage');

            $table->timestamp('last_trade_at')->nullable()->comment('Timestamp of the last executed trade');
            $table->timestamp('last_analysis_at')->nullable()->comment('Timestamp of the last market analysis');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('copilot_agents');
    }
};
