<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Executors;

use App\Domains\Copilot\Contracts\AgentExecutorInterface;
use App\Domains\Copilot\Data\OutputAgentResultData;
use App\Domains\Copilot\Models\Agent;
use App\Domains\Insights\Data\ResultInsightData;
use App\Domains\Insights\Data\StoreInsightData;
use App\Domains\Insights\Models\Insight;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Prism\Prism\Facades\Prism;
use Prism\Prism\Schema\ArraySchema;
use Prism\Prism\Schema\ObjectSchema;
use Prism\Prism\Schema\StringSchema;
use Prism\Prism\Structured\Response;
use RuntimeException;

final readonly class MarketResearchExecutor implements AgentExecutorInterface
{
    public function __construct() {}

    public function run(Agent $agent, array $payload): OutputAgentResultData
    {
        $startTime = microtime(true);
        Log::info("Running Market Research Agent: {$agent->name}", ['agent_id' => $agent->id]);

        try {
            $symbol = $payload['symbol'] ?? null;

            if (!$symbol) {
                throw new InvalidArgumentException('Symbol is required for market research.');
            }

            $aiProvider = $agent->getConfig('ai_provider', 'perplexity');
            $aiModel = $agent->getConfig('ai_model', 'sonar-pro');

            // Override model if provided in payload
            $requestModel = $payload['model'] ?? $aiModel;
            $requestTimeRange = $payload['time_range'] ?? '24h';
            $requestTopic = $payload['topic'] ?? null;

            $data = new StoreInsightData(
                symbol: $symbol,
                context: [
                    'provider' => $aiProvider,
                    'topic' => $requestTopic,
                    'time_range' => $requestTimeRange,
                    'model' => $requestModel
                ]
            );

            $result = $this->call($agent, $data, $requestModel, $requestTimeRange, $requestTopic);

            if (!$result || !$result->structured) {
                throw new RuntimeException('Failed to generate insights.');
            }

            $structuredData = $result->structured;

            $executionTime = (int)((microtime(true) - $startTime) * 1000);

            return OutputAgentResultData::success(
                agent: $agent,
                data: $structuredData,
                meta: [
                    'usage' => [
                        'prompt_tokens' => $result->usage->promptTokens,
                        'completion_tokens' => $result->usage->completionTokens,
                        'total_tokens' => $result->usage->promptTokens + $result->usage->completionTokens,
                    ],
                    'finish_reason' => $result->finishReason->value ?? null,
                ],
                executionTimeMs: $executionTime
            );
        } catch (Exception $e) {
            Log::error('Error executing Market Research Agent', [
                'agent_id' => $agent->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $executionTime = (int)((microtime(true) - $startTime) * 1000);

            return OutputAgentResultData::failed(
                agent: $agent,
                error: $e->getMessage(),
                executionTimeMs: $executionTime
            );
        }
    }

    private function call(Agent $agent, StoreInsightData $data, string $model, string $timeRange, ?string $topic): ?Response
    {
        try {
            $symbol = Str::upper($data->symbol);
            $timeContext = $this->getTimeContext($timeRange);
            $hours = $this->getTimeHours($timeRange);

            $defaultSystemPrompt = 'You are a professional financial analyst. Your task is to provide comprehensive financial news updates and market analysis in a specific JSON format. Focus on accuracy, relevance, and actionable insights. Always cite recent sources.';

            $systemPrompt = $agent->getConfig('system_prompt', $defaultSystemPrompt);

            $defaultUserPrompt = "Analyze the latest developments for {symbol} based on credible sources from the past {hours} hours.
Return the result in the strict structured JSON format defined in the schema.
Ensure all fields are populated with data-driven analysis.";

            if ($topic) {
                $defaultUserPrompt .= "\nFocus specifically on: {$topic}";
            }

            $userPromptTemplate = $agent->getConfig('user_prompt_template', $defaultUserPrompt);

            // Replace placeholders in the prompt
            $userPrompt = str_replace(
                ['{symbol}', '{hours}'],
                [$symbol, $hours],
                $userPromptTemplate
            );

            $aiProvider = $data->context['provider'] ?? 'perplexity';

            if ($aiProvider === 'openai') {
                Log::warning('OpenAI provider requested but standard implementation is pending. Using Perplexity logic as fallback.');
            }

            $schema = new ObjectSchema(
                'financial_news_analysis',
                'Structured financial market analysis',
                [
                    new StringSchema('title', 'A concise, engaging title for the insight'),
                    new StringSchema('body', 'A comprehensive body text summarizing the insight'),
                    // Summary Section
                    new ObjectSchema(
                        'summary',
                        'Executive summary of the stock performance and news',
                        [
                            new StringSchema('overview', 'Detailed overview of the stock\'s recent performance and context'),
                            new ObjectSchema('sentiment', 'Overall sentiment', [
                                new StringSchema('value', 'Sentiment value (e.g., Neutral having Bullish Undertones)'),
                                new StringSchema('confidence', 'Confidence level (e.g., high, medium, low)'),
                            ], ['value', 'confidence']),
                            new ArraySchema('key_drivers', 'Key market drivers', new StringSchema('driver', 'Driver description')),
                        ],
                        ['overview', 'sentiment', 'key_drivers']
                    ),

                    // Analysis Section
                    new ObjectSchema(
                        'analysis',
                        'Detailed market analysis',
                        [
                            new ObjectSchema('sentiment', 'Sentiment analysis', [
                                new StringSchema('value', 'Sentiment value (e.g., Neutral, Bullish, Bearish)'),
                                new StringSchema('trend', 'Trend direction (e.g., neutral, positive, negative)'),
                            ], ['value', 'trend']),
                            new ArraySchema('trends', 'Current market trends', new StringSchema('trend', 'Trend description')),
                        ],
                        ['sentiment', 'trends']
                    ),

                    // Recommendations Section
                    new ObjectSchema(
                        'recommendations',
                        'Investment recommendations and takeaways',
                        [
                            new ObjectSchema('details', 'Detailed recommendations', [
                                new ArraySchema('key_takeaways', 'Key takeaways detailed', new StringSchema('takeaway', 'Takeaway point')),
                                new ArraySchema('stocks_to_watch', 'Related stocks to watch', new StringSchema('stock_info', 'Stock symbol and reason')),
                                new ArraySchema('market_reactions', 'Recent market reactions', new StringSchema('reaction', 'Reaction description')),
                            ], ['key_takeaways', 'stocks_to_watch', 'market_reactions']),
                            new ArraySchema('key_takeaways', 'High level key takeaways', new StringSchema('takeaway', 'Takeaway point')),
                        ],
                        ['details', 'key_takeaways']
                    ),

                    // News Section
                    new ObjectSchema(
                        'news',
                        'Relevant news items',
                        [
                            new ArraySchema('items', 'List of news items', new ObjectSchema('news_item', 'A news item', [
                                new StringSchema('headline', 'News headline'),
                                new ObjectSchema('source', 'News source', [
                                    new StringSchema('name', 'Source name'),
                                    new StringSchema('category', 'Source category (e.g., Earnings, Insider Trading)'),
                                ], ['name', 'category']),
                                new ObjectSchema('impact', 'Impact assessment', [
                                    new StringSchema('level', 'Impact level (e.g., High, Medium)'),
                                    new \Prism\Prism\Schema\BooleanSchema('is_high', 'Is this high impact?'),
                                ], ['level', 'is_high']),
                                new StringSchema('summary', 'Summary of the news item'),
                            ], ['headline', 'source', 'impact', 'summary'])),
                            new \Prism\Prism\Schema\NumberSchema('count', 'Total number of news items'),
                            new \Prism\Prism\Schema\NumberSchema('high_impact_count', 'Count of high impact news items'),
                        ],
                        ['items', 'count', 'high_impact_count']
                    ),

                    // Sources Section
                    new ObjectSchema(
                        'sources',
                        'Citations and search results',
                        [
                            new ArraySchema('citations', 'List of citations', new ObjectSchema('citation', 'Citation', [
                                new StringSchema('url', 'URL of the citation'),
                                new StringSchema('type', 'Type of citation (e.g., citation)'),
                            ], ['url', 'type'])),
                            new ArraySchema('search_results', 'Search results used', new ObjectSchema('search_result', 'Search result', [
                                new StringSchema('title', 'Title of the page'),
                                new StringSchema('url', 'URL of the page'),
                                new StringSchema('snippet', 'Relevant snippet from the page'),
                                new StringSchema('date', 'Date of the content'),
                                new StringSchema('source', 'Source name (e.g., web)'),
                            ], ['title', 'url', 'snippet', 'date', 'source'])),
                        ],
                        ['citations', 'search_results']
                    ),
                ],
                ['title', 'body', 'summary', 'analysis', 'recommendations', 'news', 'sources']
            );

            return Prism::structured()
                ->withSchema($schema)
                ->using('perplexity', $model)
                ->withSystemPrompt($systemPrompt)
                ->withPrompt($userPrompt)
                ->withClientOptions([
                    'timeout' => 120,
                ])
                ->usingTemperature(0.1)
                ->withMaxTokens(4000)
                ->withProviderOptions([
                    'return_citations' => true,
                    'return_images' => false,
                    'search_recency_filter' => $timeContext,
                ])
                ->asStructured();
        } catch (Exception $e) {
            Log::error('Error generating financial analysis', [
                'symbol' => $data->symbol,
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }




    private function getTimeContext(string $timeRange): string
    {
        return match ($timeRange) {
            '24h' => 'day',
            '1w', '7d' => 'week',
            '1m', '30d' => 'month',
            default => 'day',
        };
    }

    private function getTimeHours(string $timeRange): int
    {
        return match ($timeRange) {
            '24h' => 24,
            '1w', '7d' => 168,
            '1m', '30d' => 720,
            default => 24,
        };
    }
}
