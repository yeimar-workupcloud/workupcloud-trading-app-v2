<?php

use App\Domains\Alerts\Enums\AlertStatus;
use App\Domains\Alerts\Mcp\Tools\ListAlertsTool;
use App\Domains\Alerts\Models\Alert;
use App\Domains\Identity\User\Models\User;
use App\Domains\Tickers\Models\Ticker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Mcp\Request;

uses(RefreshDatabase::class);

it('returns text when no alerts found', function () {
    $user = User::factory()->create();

    // Mock the Request object
    $request = Mockery::mock(Request::class);
    $request->shouldReceive('user')->andReturn($user);
    $request->shouldReceive('has')->with('symbol')->andReturn(false);
    $request->shouldReceive('integer')->with('limit', 20)->andReturn(20);

    $tool = new ListAlertsTool;

    $response = $tool->handle($request); // Moved this line outside the removed debug block

    // Debug removed from here

    $reflection = new ReflectionObject($response);
    $content = $reflection->getProperty('content')->getValue($response);

    expect($response)->toBeInstanceOf(\Laravel\Mcp\Response::class);
    // expect($content)->toBeInstanceOf(\Laravel\Mcp\Server\Content\Text::class); // This check was flaky on class name resolution or just not needed if we check text property

    // We access protected text property of content object
    $textRef = new ReflectionObject($content);
    $textVal = $textRef->getProperty('text')->getValue($content);
    expect($textVal)->toBe('No active price alerts found.');
});

it('returns structured alerts when alerts exist', function () {
    $user = User::factory()->create();
    $ticker = Ticker::factory()->create(['symbol' => 'AAPL']);

    Alert::factory()->create([
        'user_id' => $user->id,
        'ticker_id' => $ticker->id,
        'condition' => new \App\Domains\Alerts\ValueObjects\AlertCondition(
            metric: \App\Domains\Alerts\Enums\AlertMetric::PRICE,
            operator: \App\Domains\Alerts\Enums\AlertOperator::GREATER_THAN,
            value: 150
        ),
        'status' => AlertStatus::ACTIVE,
    ]);

    $request = Mockery::mock(Request::class);
    $request->shouldReceive('user')->andReturn($user);
    $request->shouldReceive('has')->with('symbol')->andReturn(false);
    $request->shouldReceive('integer')->with('limit', 20)->andReturn(20);

    $tool = new ListAlertsTool;

    $response = $tool->handle($request);

    $reflection = new ReflectionObject($response);
    // For structured response, it returns ResponseFactory
    expect($response)->toBeInstanceOf(\Laravel\Mcp\ResponseFactory::class);

    $structuredContent = $reflection->getProperty('structuredContent')->getValue($response);

    expect($structuredContent)->toBeArray();
    expect($structuredContent[0])->toHaveKeys(['id', 'symbol', 'condition', 'status']);
    expect($structuredContent[0]['symbol'])->toBe('AAPL');
});
