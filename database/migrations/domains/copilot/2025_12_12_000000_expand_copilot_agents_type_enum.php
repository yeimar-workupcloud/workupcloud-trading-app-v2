<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // For SQLite in testing, we need to recreate the table or use raw SQL
        // For MySQL/PostgreSQL, we can modify the enum directly

        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'sqlite') {
            // SQLite doesn't support ALTER COLUMN, so we need to recreate
            // This is primarily for testing; in production, use a different approach
            DB::statement('PRAGMA foreign_keys=off');

            Schema::table('copilot_agents', function (Blueprint $table) {
                $table->dropColumn('type');
            });

            Schema::table('copilot_agents', function (Blueprint $table) {
                $table->string('type')->default('strategy_trader')->after('description');
            });

            DB::statement('PRAGMA foreign_keys=on');
        } elseif ($driver === 'pgsql') {
            // PostgreSQL uses Check Constraints for Enums in Laravel by default
            // Find the check constraint name dynamically to be safe
            $constraintResult = DB::select("
                SELECT conname 
                FROM pg_constraint 
                JOIN pg_attribute ON pg_attribute.attnum = ANY(pg_constraint.conkey) 
                AND pg_attribute.attrelid = pg_constraint.conrelid
                WHERE pg_constraint.conrelid = 'copilot_agents'::regclass 
                AND pg_attribute.attname = 'type' 
                AND pg_constraint.contype = 'c'
            ");

            if (! empty($constraintResult)) {
                foreach ($constraintResult as $row) {
                    DB::statement("ALTER TABLE copilot_agents DROP CONSTRAINT IF EXISTS \"{$row->conname}\"");
                }
            } else {
                DB::statement('ALTER TABLE copilot_agents DROP CONSTRAINT IF EXISTS copilot_agents_type_check');
            }

            DB::statement("ALTER TABLE copilot_agents ADD CONSTRAINT copilot_agents_type_check CHECK (type::text IN (
                'market_researcher', 
                'strategy_trader', 
                'risk_guardian',
                'scalper',
                'swing',
                'trend',
                'mean_reversion',
                'momentum',
                'arbitrage',
                'custom'
            ))");
            DB::statement("ALTER TABLE copilot_agents ALTER COLUMN type SET DEFAULT 'strategy_trader'");
        } else {
            // For MySQL
            DB::statement("ALTER TABLE copilot_agents MODIFY COLUMN type ENUM(
                'market_researcher', 
                'strategy_trader', 
                'risk_guardian',
                'scalper',
                'swing',
                'trend',
                'mean_reversion',
                'momentum',
                'arbitrage',
                'custom'
            ) NOT NULL DEFAULT 'strategy_trader'");
        }
    }

    public function down(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'sqlite') {
            Schema::table('copilot_agents', function (Blueprint $table) {
                $table->dropColumn('type');
            });

            Schema::table('copilot_agents', function (Blueprint $table) {
                $table->enum('type', ['market_researcher', 'strategy_trader', 'risk_guardian'])
                    ->after('description');
            });
        } elseif ($driver === 'pgsql') {
            DB::statement('ALTER TABLE copilot_agents DROP CONSTRAINT IF EXISTS copilot_agents_type_check');
            DB::statement("ALTER TABLE copilot_agents ADD CONSTRAINT copilot_agents_type_check CHECK (type::text IN ('market_researcher', 'strategy_trader', 'risk_guardian'))");
        } else {
            DB::statement("ALTER TABLE copilot_agents MODIFY COLUMN type ENUM(
                'market_researcher', 
                'strategy_trader', 
                'risk_guardian'
            ) NOT NULL");
        }
    }
};
