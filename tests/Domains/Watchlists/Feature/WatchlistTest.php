<?php

declare(strict_types=1);

use App\Domains\Identity\User\Models\User;
use App\Domains\Watchlists\Models\Watchlist;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;

uses(RefreshDatabase::class, WithFaker::class);

test('can create watchlist without error', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->postJson(route('api.v1.watchlists.store'), [
            'name' => 'My Test Watchlist',
            'description' => 'A description',
            'is_default' => true,
        ]);

    $response->assertStatus(201)
        ->assertJsonStructure([
            'data' => [
                'id',
                'name',
                'description',
                'is_default',
                '_links',
            ],
        ]);
});

test('can update watchlist without error', function (): void {
    $user = User::factory()->create();
    $watchlist = Watchlist::factory()->create(['user_id' => $user->id]);

    $response = $this->actingAs($user)
        ->putJson(route('api.v1.watchlists.update', $watchlist->id), [
            'name' => 'Updated Name',
            'description' => 'Updated Description',
        ]);

    $response->assertStatus(200)
        ->assertJson([
            'data' => [
                'name' => 'Updated Name',
                'description' => 'Updated Description',
            ],
        ]);
});
