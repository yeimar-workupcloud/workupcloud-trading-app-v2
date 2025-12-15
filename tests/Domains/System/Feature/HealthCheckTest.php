<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\WithApi;

uses(RefreshDatabase::class);
uses(WithApi::class);

it('can access the application', function (): void {
    $response = $this->get('/');

    // Root path redirects to dashboard which requires auth, so expect redirect
    $response->assertRedirect(route('dashboard'));
});

it('can authenticate and access protected routes', function (): void {
    $user = $this->authenticatedUser();

    $response = $this->actingAs($user, 'sanctum')
        ->getJson(route('api.v1.auth.me'));

    $this->assertApiResponse($response);

    expect($response->json('data.id'))->toBe($user->id);
    expect($response->json('data.email'))->toBe($user->email);
});

it('returns 401 for unauthenticated requests to protected routes', function (): void {
    $response = $this->getJson(route('api.v1.auth.me'));

    $response->assertStatus(401);
});
