<?php

declare(strict_types=1);

use App\Domains\Alerts\Enums\AlertMetric;
use App\Domains\Alerts\Enums\AlertNotificationType;
use App\Domains\Alerts\Enums\AlertOperator;
use App\Domains\Alerts\Enums\AlertStatus;
use App\Domains\Alerts\Models\Alert;
use App\Domains\Identity\User\Models\User;
use App\Domains\Tickers\Models\Ticker;
use App\Domains\Watchlists\Models\Watchlist;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->watchlist = Watchlist::factory()->create(['user_id' => $this->user->id]);
    $this->ticker = Ticker::factory()->create();
});

it('can list alerts for the authenticated user', function () {
    Alert::factory()->count(3)->create(['user_id' => $this->user->id]);
    Alert::factory()->count(2)->create(); // Alerts from other users

    $response = $this->actingAs($this->user, 'sanctum')->getJson('/api/v1/alerts');

    $response->assertStatus(200)
        ->assertJsonCount(3, 'data')
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'user_id',
                    'watchlist_id',
                    'ticker_id',
                    'condition',
                    'notification_type',
                    'status',
                    'last_triggered',
                    'created_at',
                    'updated_at',
                ],
            ],
        ]);
});

it('can create an alert for the authenticated user', function () {
    $alertData = [
        'watchlist_id' => $this->watchlist->id,
        'ticker_id' => $this->ticker->id,
        'condition' => [
            'metric' => AlertMetric::PRICE->value,
            'operator' => AlertOperator::GREATER_THAN->value,
            'value' => 100,
        ],
        'notification_type' => AlertNotificationType::EMAIL->value,
    ];

    $response = $this->actingAs($this->user, 'sanctum')->postJson('/api/v1/alerts', $alertData);

    $response->assertStatus(201)
        ->assertJsonFragment([
            'notification_type' => AlertNotificationType::EMAIL->value,
            'status' => AlertStatus::ACTIVE->value,
            'user_id' => $this->user->id,
        ])
        ->assertJsonPath('data.condition.metric', AlertMetric::PRICE->value)
        ->assertJsonPath('data.condition.operator', AlertOperator::GREATER_THAN->value)
        ->assertJsonPath('data.condition.value', 100);

    // assertDatabaseHas checking for JSON might be tricky, so we check scalar fields
    $this->assertDatabaseHas('alerts', [
        'user_id' => $this->user->id,
        'watchlist_id' => $this->watchlist->id,
        'ticker_id' => $this->ticker->id,
        'notification_type' => AlertNotificationType::EMAIL->value,
        'status' => AlertStatus::ACTIVE->value,
    ]);
});

it('can show an alert for the authenticated user', function () {
    $alert = Alert::factory()->create(['user_id' => $this->user->id]);

    $response = $this->actingAs($this->user, 'sanctum')->getJson("/api/v1/alerts/{$alert->id}");

    $response->assertStatus(200)
        ->assertJsonFragment([
            'id' => $alert->id,
        ]);
});

it('cannot show an alert from another user', function () {
    $alert = Alert::factory()->create(); // Belongs to another user

    $response = $this->actingAs($this->user, 'sanctum')->getJson("/api/v1/alerts/{$alert->id}");

    $response->assertStatus(403);
});

it('can update an alert for the authenticated user', function () {
    $alert = Alert::factory()->create(['user_id' => $this->user->id]);
    $newTicker = Ticker::factory()->create();

    $updateData = [
        'condition' => [
            'metric' => AlertMetric::PRICE->value,
            'operator' => AlertOperator::LESS_THAN->value,
            'value' => 50,
        ],
        'ticker_id' => $newTicker->id,
        'status' => AlertStatus::INACTIVE->value,
    ];

    $response = $this->actingAs($this->user, 'sanctum')->putJson("/api/v1/alerts/{$alert->id}", $updateData);

    $response->assertStatus(200)
        ->assertJsonFragment([
            'id' => $alert->id,
            'ticker_id' => $newTicker->id,
            'status' => AlertStatus::INACTIVE->value,
        ])
        ->assertJsonPath('data.condition.metric', AlertMetric::PRICE->value)
        ->assertJsonPath('data.condition.operator', AlertOperator::LESS_THAN->value)
        ->assertJsonPath('data.condition.value', 50);

    $this->assertDatabaseHas('alerts', [
        'id' => $alert->id,
        'ticker_id' => $newTicker->id,
        'status' => AlertStatus::INACTIVE->value,
    ]);
});

it('cannot update an alert from another user', function () {
    $alert = Alert::factory()->create(); // Belongs to another user

    $updateData = [
        'condition' => [
            'metric' => AlertMetric::PRICE->value,
            'operator' => AlertOperator::LESS_THAN->value,
            'value' => 50,
        ],
    ];

    $response = $this->actingAs($this->user, 'sanctum')->putJson("/api/v1/alerts/{$alert->id}", $updateData);

    $response->assertStatus(403);
});

it('can delete an alert for the authenticated user', function () {
    $alert = Alert::factory()->create(['user_id' => $this->user->id]);

    $response = $this->actingAs($this->user, 'sanctum')->deleteJson("/api/v1/alerts/{$alert->id}");

    $response->assertStatus(204);

    $this->assertDatabaseMissing('alerts', ['id' => $alert->id]);
});

it('cannot delete an alert from another user', function () {
    $alert = Alert::factory()->create(); // Belongs to another user

    $response = $this->actingAs($this->user, 'sanctum')->deleteJson("/api/v1/alerts/{$alert->id}");

    $response->assertStatus(403);
});
