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
        Schema::create('ticker_insights', function (Blueprint $table) {
            $table->uuid('id')->primary()->comment('Unique identifier for the insight');

            $table->uuid('user_id')->nullable()->index()->comment('ID of the user who requested/created the insight (if applicable)');

            $table->string('title')->nullable()->comment('Title of the insight or analysis');
            $table->text('body')->nullable()->comment('Main content or summary of the insight');
            $table->string('sentiment', 20)->nullable()->comment('Overall sentiment: bullish, bearish, neutral');
            $table->boolean('is_pinned')->default(false)->comment('Whether the insight is pinned to the dashboard');
            $table->timestamp('published_at')->nullable()->comment('When the insight was published');

            $table->string('symbol', 10)->index()->comment('Ticker symbol this insight relates to');

            $table->json('executive_summary')->nullable()->comment('Structured executive summary');
            $table->json('market_analysis')->nullable()->comment('Detailed market analysis data');
            $table->json('news_items')->nullable()->comment('List of news items used for this analysis');
            $table->json('insights_recommendations')->nullable()->comment('Specific insights and actionable recommendations');
            $table->json('citations')->nullable()->comment('Sources and citations');
            $table->json('search_results')->nullable()->comment('Raw search results used for generation');

            $table->string('status', 50)->default('pending')->index()->comment('Generation status: pending, processing, completed, failed');

            $table->string('time_range', 10)->default('24h')->comment('Time range for the analysis (e.g., 24h, 7d)');
            $table->string('query_topic')->nullable()->comment('Specific topic queried');
            $table->string('model_used')->nullable()->comment('AI model used for generation');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticker_insights');
    }
};
