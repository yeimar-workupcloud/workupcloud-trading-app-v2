<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('copilot_messages', function (Blueprint $table) {
            // AI Response Metadata
            $table->string('finish_reason')->nullable()->after('model_used')
                ->comment('Reason the AI stopped generating (stop, length, tool_calls, etc.)');

            // Citations from AI (for Perplexity and other grounded models)
            $table->json('citations')->nullable()->after('attachments')
                ->comment('Citations and sources referenced in the response');

            // Additional metadata from the AI response
            $table->json('response_metadata')->nullable()->after('citations')
                ->comment('Additional metadata from AI response (search results, etc.)');

            // Cache token tracking for cost optimization
            $table->integer('cache_write_tokens')->default(0)->after('output_tokens')
                ->comment('Tokens written to cache');
            $table->integer('cache_read_tokens')->default(0)->after('cache_write_tokens')
                ->comment('Tokens read from cache');
        });
    }

    public function down(): void
    {
        Schema::table('copilot_messages', function (Blueprint $table) {
            $table->dropColumn([
                'finish_reason',
                'citations',
                'response_metadata',
                'cache_write_tokens',
                'cache_read_tokens',
            ]);
        });
    }
};
