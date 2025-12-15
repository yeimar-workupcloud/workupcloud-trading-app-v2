<?php

use App\Domains\Alerts\Enums\AlertMetric;
use App\Domains\Alerts\Enums\AlertOperator;
use App\Domains\Alerts\Mcp\Tools\CreatePriceAlertTool;
use App\Domains\Alerts\Models\Alert;
use App\Domains\Identity\User\Models\User;
use App\Domains\Tickers\Models\Ticker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Mcp\Request;

uses(RefreshDatabase::class);

test('creates alert with valid parameters', function () {
    $user = User::factory()->create();
    $ticker = Ticker::factory()->create(['symbol' => 'AAPL']);

    $request = Mockery::mock(Request::class);
    $request->shouldReceive('user')->andReturn($user);
    $request->shouldReceive('string')->with('symbol')->andReturn('AAPL');
    $request->shouldReceive('string')->with('metric')->andReturn('PRICE');
    $request->shouldReceive('string')->with('operator')->andReturn('GT');
    $request->shouldReceive('float')->with('value')->andReturn(150.0);
    $request->shouldReceive('string')->with('notification_type', 'EMAIL')->andReturn('EMAIL');

    $tool = new CreatePriceAlertTool;

    // Resolve CreateAlertAction from container
    $action = resolve(\App\Domains\Alerts\Actions\CreateAlertAction::class);

    $response = $tool->handle($request, $action);

    $reflection = new \ReflectionObject($response);
    $structuredContent = $reflection->getProperty('structuredContent')->getValue($response);

    expect($structuredContent['status'])->toBe('success');

    $alert = Alert::first();
    expect($alert)->not->toBeNull()
        ->and($alert->user_id)->toBe($user->id)
        ->and($alert->ticker_id)->toBe($ticker->id)
        ->and($alert->condition->metric)->toBe(AlertMetric::PRICE)
        ->and($alert->condition->operator)->toBe(AlertOperator::GREATER_THAN)
        ->and($alert->condition->value)->toEqual(150.0);
});
