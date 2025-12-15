<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('copilot_agent_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('agent_id')->constrained('copilot_agents')->cascadeOnDelete();

            $table->json('payload')->nullable()->comment('Input payload for the execution');
            $table->json('result')->nullable()->comment('Output result of the execution');
            $table->text('error')->nullable()->comment('Error message if failed');
            $table->integer('execution_time_ms')->nullable()->comment('Duration in milliseconds');

            $table->timestamps();

            // Index for querying logs by agent and time
            $table->index(['agent_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('copilot_agent_logs');
    }
};
