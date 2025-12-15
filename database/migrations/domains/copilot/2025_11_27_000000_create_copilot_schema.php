<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop existing if exists from previous step to ensure clean state for new schema
        Schema::dropIfExists('copilot_messages');
        Schema::dropIfExists('copilot_conversations');

        Schema::create('copilot_conversations', function (Blueprint $table) {
            $table->uuid('id')->primary()->comment('Unique identifier for the conversation');
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete()->comment('User who owns the conversation');
            $table->string('title')->nullable()->comment('Conversation title or summary');
            $table->string('summary')->nullable()->comment('Brief summary of the conversation context');
            $table->string('context_mode')->default('general')->comment('Mode: general, deep_dive, trading_mode');
            $table->string('context_ticker', 10)->nullable()->comment('Specific ticker context if applicable');
            $table->json('metadata')->nullable()->comment('Additional metadata');
            $table->timestamp('last_activity_at')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('copilot_messages', function (Blueprint $table) {
            $table->uuid('id')->primary()->comment('Unique identifier for the message');
            $table->foreignUuid('copilot_conversation_id')->constrained()->cascadeOnDelete()->comment('Parent conversation ID');
            $table->enum('role', ['user', 'assistant', 'system', 'tool'])->comment('Role of the message sender');
            $table->text('content')->nullable()->comment('Message content');

            // Advanced AI Fields
            $table->json('tool_calls')->nullable()->comment('Array of function calls requested by AI');
            $table->json('tool_results')->nullable()->comment('Results from executed tools');
            $table->json('attachments')->nullable()->comment('Attachments like images or files');

            // Integrations
            $table->uuid('generated_insight_id')->nullable()->comment('Link to internal Insight model');

            // Usage Tracking
            $table->integer('input_tokens')->default(0)->comment('Tokens consumed by input');
            $table->integer('output_tokens')->default(0)->comment('Tokens generated in output');
            $table->string('model_used')->default('gpt-4o')->comment('AI model used for generation');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('copilot_messages');
        Schema::dropIfExists('copilot_conversations');
    }
};
