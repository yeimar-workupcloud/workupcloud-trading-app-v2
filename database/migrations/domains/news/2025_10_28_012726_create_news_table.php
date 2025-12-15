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

        Schema::create('news', function (Blueprint $table) {
            // Core Identifiers
            $table->uuid('id')->primary()->comment('Unique identifier for the news item (UUID, e.g., 550e8400-e29b-41d4-a716-446655440000)');
            $table->string('external_id')->unique()->nullable()->comment('Unique identifier provided by the external source (e.g., 123456789-FN)');
            $table->string('provider_name')->nullable()->comment('Name of the data provider (e.g., Finnhub, Google News, Investing.com)');
            $table->uuid('ticker_id')->nullable()->comment('Foreign key to the associated ticker (company or asset) (e.g., 550e8400-e29b-41d4-a716-446655440001)');

            // Content
            $table->string('title')->comment('Title of the news item (e.g., TSLA Stock Jumps on Q3 Earnings Beat)');
            $table->text('summary')->nullable()->comment('Summary or subtitle of the news item (e.g., The electric car maker exceeded analyst expectations.)');
            $table->longText('content')->nullable()->comment('Full content of the news item');
            $table->string('url')->nullable()->comment('Original URL of the news item (e.g., https://www.reuters.com/article/tsla-earnings)');
            $table->string('image_url')->nullable()->comment('URL of the main image (e.g., https://example.com/images/tesla.jpg)');
            $table->string('language', 5)->default('en')->comment('Language of the news item (ISO 639-1, e.g., en, es, zh)');

            // Source and Attribution
            $table->string('source_name')->nullable()->comment('Readable name of the source (e.g., Reuters, Bloomberg)');
            $table->string('source_domain')->nullable()->index()->comment('Web domain of the source (e.g., reuters.com, bloomberg.com)');
            $table->string('author')->nullable()->comment('Author of the news item (e.g., Jane Doe)');

            // Financial & Sentiment Analysis
            $table->decimal('sentiment_score', 6, 4)->nullable()->index()->comment('Sentiment score (-1.0 to 1.0, e.g., 0.85 for positive, -0.42 for negative)');
            $table->decimal('sentiment_magnitude', 6, 4)->nullable()->comment('Magnitude or intensity of the sentiment (e.g., 0.95 for strong emotion)');
            $table->unsignedTinyInteger('relevance_score')->nullable()->comment('Relevance score (0-100, e.g., 95 if highly relevant to ticker)');
            $table->string('category')->nullable()->index()->comment('General category or main topic (e.g., Technology, Energy, Finance)');
            $table->string('event_type')->nullable()->comment('Specific type of financial event (e.g., Q3 Earnings Release, Acquisition, Product Launch)');
            $table->json('tags')->nullable()->comment('Tags or keywords (JSON format, e.g., ["TSLA", "Stock Split", "Elon Musk"])');

            // Time and Status
            $table->dateTime('published_at')->nullable()->index()->comment('Original publication date and time');
            $table->dateTime('fetched_at')->useCurrent()->comment('Date and time of extraction and storage');
            $table->boolean('is_read')->default(false)->comment('Indicates if the news item has been read (0 or 1)');
            $table->boolean('is_important')->default(false)->index()->comment('Indicates if the news item is important/featured (0 or 1)');
            $table->timestamps(); // created_at and updated_at

            // Foreign Key for the 'tickers' table with cascade deletion
            $table->foreign('ticker_id')->references('id')->on('tickers')->onDelete('cascade');

            // Composite indexes for high-performance searches
            $table->index(['ticker_id', 'published_at']);
            $table->index(['ticker_id', 'is_important', 'published_at']);
            $table->index(['published_at', 'is_important']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};
