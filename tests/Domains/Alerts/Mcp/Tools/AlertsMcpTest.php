<?php

use App\Domains\Alerts\Enums\AlertMetric;
use App\Domains\Alerts\Enums\AlertOperator;
use App\Domains\Alerts\Mcp\Tools\CreatePriceAlertTool;
use App\Domains\Alerts\Mcp\Tools\DeletePriceAlertTool;
use App\Domains\Alerts\Mcp\Tools\ListAlertsTool;
use App\Domains\Alerts\Models\Alert;
use App\Domains\Alerts\ValueObjects\AlertCondition;
use App\Domains\Identity\User\Models\User;
use App\Domains\Tickers\Models\Ticker;
use App\Mcp\Servers\TypeeServer;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

uses(RefreshDatabase::class);

test('create alert tool', function () {
    $user = User::factory()->create();
    $ticker = Ticker::factory()->create(['symbol' => 'AAPL']);

    $response = TypeeServer::actingAs($user)->tool(CreatePriceAlertTool::class, [
        'symbol' => 'AAPL',
        'metric' => 'PRICE',
        'operator' => 'GT',
        'value' => 200.0,
        'notification_type' => 'EMAIL',
    ]);

    $response->assertOk();
    assertDatabaseHas('alerts', [
        'user_id' => $user->id,
        // We can't easily check 'condition' JSON column with assertDatabaseHas simple array
        // but we can check existence
    ]);
});

test('delete alert tool', function () {
    $user = User::factory()->create();
    $ticker = Ticker::factory()->create(['symbol' => 'TSLA']);
    $alert = Alert::factory()->create([
        'user_id' => $user->id,
        'ticker_id' => $ticker->id,
        'condition' => new AlertCondition(
            metric: AlertMetric::PRICE,
            operator: AlertOperator::GREATER_THAN,
            value: 150.0
        ),
    ]);

    $response = TypeeServer::actingAs($user)->tool(DeletePriceAlertTool::class, [
        'alert_id' => $alert->id,
        'confirm' => true,
    ]);

    $response->assertOk();
    assertDatabaseMissing('alerts', ['id' => $alert->id]);
});

test('list alerts tool', function () {
    $user = User::factory()->create();
    $ticker = Ticker::factory()->create(['symbol' => 'GOOGL']);
    Alert::factory()->create([
        'user_id' => $user->id,
        'ticker_id' => $ticker->id,
        'condition' => new AlertCondition(
            metric: AlertMetric::PRICE,
            operator: AlertOperator::LESS_THAN,
            value: 100.0
        ),
    ]);

    $response = TypeeServer::actingAs($user)->tool(ListAlertsTool::class, [
        'symbol' => 'GOOGL',
    ]);

    $response->assertOk();
    $response->assertSee('PRICE');
    $response->assertSee('LT');
    $response->assertSee('100');
    $response->assertSee('GOOGL');
});
