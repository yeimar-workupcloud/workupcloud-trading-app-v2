<?php

declare(strict_types=1);

namespace Tests\Concerns;

use App\Domains\Identity\User\Models\User;
use Illuminate\Support\Facades\Http;

trait WithApi
{
    protected function authenticatedUser(array $attributes = []): User
    {
        return User::factory()->create($attributes);
    }

    protected function actingAsAuthenticatedUser(?User $user = null): static
    {
        $user = $user ?? $this->authenticatedUser();

        return $this->actingAs($user, 'sanctum');
    }

    protected function mockExternalApis(): void
    {
        // Mock Perplexity API
        Http::fake([
            'api.perplexity.ai/*' => Http::response([
                'choices' => [
                    ['message' => ['content' => 'Mocked AI response']],
                ],
            ]),
        ]);

        // Mock Yahoo Finance API
        Http::fake([
            'query1.finance.yahoo.com/*' => Http::response([
                'chart' => [
                    'result' => [
                        [
                            'meta' => ['regularMarketPrice' => 150.00],
                            'timestamp' => [time()],
                            'indicators' => [
                                'quote' => [
                                    ['close' => [150.00]],
                                ],
                            ],
                        ],
                    ],
                ],
            ]),
        ]);

        // Mock Finnhub API
        Http::fake([
            'finnhub.io/*' => Http::response([
                'c' => 150.00, // current price
                'h' => 155.00, // high
                'l' => 145.00, // low
                'o' => 148.00, // open
                'pc' => 149.00, // previous close
                't' => time(),
            ]),
        ]);
    }

    protected function assertApiResponse($response, int $status = 200): void
    {
        $response->assertStatus($status);

        if ($status >= 200 && $status < 300) {
            $response->assertJsonStructure([
                'data',
                '_links' => ['self'],
            ]);
        } else {
            $response->assertJsonStructure([
                'error' => [
                    'status',
                    'code',
                    'title',
                ],
            ]);
        }
    }

    protected function assertValidationError($response, array $fields = []): void
    {
        $response->assertStatus(422)
            ->assertJson([
                'error' => [
                    'status' => 422,
                    'code' => 'VALIDATION_ERROR',
                    'title' => 'Validation failed for the request payload.',
                ],
            ]);

        if (! empty($fields)) {
            foreach ($fields as $field) {
                $response->assertJsonPath(
                    'error.details.*.source.pointer',
                    fn ($pointers) => in_array("/{$field}", $pointers, true)
                );
            }
        }
    }
}
