<?php

namespace App\Mcp\Servers;

use App\Domains\Alerts\Mcp\Resources\AlertResource;
use App\Domains\Alerts\Mcp\Tools\CreatePriceAlertTool;
use App\Domains\Alerts\Mcp\Tools\DeletePriceAlertTool;
use App\Domains\Alerts\Mcp\Tools\ListAlertsTool;
use App\Domains\Copilot\Mcp\Resources\ConversationsResource;
use App\Domains\Copilot\Mcp\Tools\CreateConversationTool;
use App\Domains\Identity\Mcp\Prompts\UserOnboardingPrompt;
use App\Domains\Identity\Mcp\Resources\UserProfileResource;
use App\Domains\Identity\Mcp\Tools\UpdateUserProfileTool;
use App\Domains\Insights\Mcp\Prompts\ExplainInsightPrompt;
use App\Domains\Insights\Mcp\Resources\RecentInsightsResource;
use App\Domains\Insights\Mcp\Tools\GenerateInsightTool;
use App\Domains\News\Mcp\Tools\GetMarketNewsTool;
use App\Domains\News\Mcp\Tools\GetTickerNewsTool;
use App\Domains\System\Mcp\Resources\SystemHealthResource;
use App\Domains\Tickers\Mcp\Prompts\AnalyzeTickerPrompt;
use App\Domains\Tickers\Mcp\Prompts\TypeeMorningBriefingPrompt;
use App\Domains\Tickers\Mcp\Resources\MarketStatusResource;
use App\Domains\Tickers\Mcp\Resources\TickerFundamentalsResource;
use App\Domains\Tickers\Mcp\Resources\TrendingTickersResource;
use App\Domains\Tickers\Mcp\Tools\CreateTickerTool;
use App\Domains\Tickers\Mcp\Tools\DeleteTickerTool;
use App\Domains\Tickers\Mcp\Tools\GetTechnicalIndicatorsTool;
use App\Domains\Tickers\Mcp\Tools\GetTickerHistoryTool;
use App\Domains\Tickers\Mcp\Tools\GetTickerQuoteTool;
use App\Domains\Tickers\Mcp\Tools\ListTickersTool;
use App\Domains\Tickers\Mcp\Tools\SearchTickersTool;
use App\Domains\Tickers\Mcp\Tools\UpdateTickerTool;
use App\Domains\Watchlists\Mcp\Resources\WatchlistResource;
use App\Domains\Watchlists\Mcp\Tools\AddToWatchlistTool;
use App\Domains\Watchlists\Mcp\Tools\CreateWatchlistTool;
use App\Domains\Watchlists\Mcp\Tools\DeleteWatchlistTool;
use App\Domains\Watchlists\Mcp\Tools\RemoveFromWatchlistTool;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Prompt;
use Laravel\Mcp\Server\Resource;
use Laravel\Mcp\Server\Tool;

class TypeeServer extends Server
{
    /**
     * The MCP server's name.
     */
    protected string $name = 'Typee Trading Assistant';

    /**
     * The MCP server's version.
     */
    protected string $version = '1.0.0';

    /**
     * The MCP server's instructions for the LLM.
     */
    protected string $instructions = 'You are Typee, an intelligent trading assistant. You provide precise market data, technical analysis, and news summary. When analyzing tickers, always prefer data over speculation. Be concise and professional.';

    /**
     * The tools registered with this MCP server.
     *
     * @var array<int, class-string<Tool>>
     */
    protected array $tools = [
        // Tickers
        GetTickerQuoteTool::class,
        SearchTickersTool::class,
        GetTickerHistoryTool::class,
        GetTechnicalIndicatorsTool::class,
        CreateTickerTool::class,
        UpdateTickerTool::class,
        DeleteTickerTool::class,
        ListTickersTool::class,

        // Watchlists
        AddToWatchlistTool::class,
        RemoveFromWatchlistTool::class,
        CreateWatchlistTool::class,
        DeleteWatchlistTool::class,

        // Alerts
        CreatePriceAlertTool::class,
        DeletePriceAlertTool::class,
        ListAlertsTool::class,

        // News
        GetTickerNewsTool::class,
        GetMarketNewsTool::class,

        // Identity
        UpdateUserProfileTool::class,

        // Insights
        GenerateInsightTool::class,

        // Copilot
        CreateConversationTool::class,
    ];

    /**
     * The resources registered with this MCP server.
     *
     * @var array<int, class-string<Resource>>
     */
    protected array $resources = [
        // Tickers
        TickerFundamentalsResource::class,
        MarketStatusResource::class,
        TrendingTickersResource::class,

        // Watchlists
        WatchlistResource::class,

        // Alerts
        AlertResource::class,

        // Identity
        UserProfileResource::class,

        // Insights
        RecentInsightsResource::class,

        // System
        SystemHealthResource::class,

        // Copilot
        ConversationsResource::class,
    ];

    /**
     * The prompts registered with this MCP server.
     *
     * @var array<int, class-string<Prompt>>
     */
    protected array $prompts = [
        AnalyzeTickerPrompt::class,
        TypeeMorningBriefingPrompt::class,
        UserOnboardingPrompt::class,
        ExplainInsightPrompt::class,
    ];
}
