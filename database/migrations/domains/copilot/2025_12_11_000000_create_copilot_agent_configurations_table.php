<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('copilot_agent_configurations', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('agent_id')->constrained('copilot_agents')->cascadeOnDelete();

            $table->string('key')->index()->comment('Configuration key');
            $table->text('value')->nullable()->comment('Configuration value');

            $table->timestamps();

            $table->unique(['agent_id', 'key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('copilot_agent_configurations');
    }
};
