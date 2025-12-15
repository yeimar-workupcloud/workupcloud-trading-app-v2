<?php

declare(strict_types=1);

namespace App\Domains\Identity\Authentication\Docs;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

/**
 * Trait que contiene la documentación OpenAPI para el endpoint de Me (Current User).
 */
trait MeDoc
{
    /**
     * Documentación del endpoint GET /api/v1/auth/me
     *
     * Obtiene la información del usuario autenticado actual.
     */
    #[OA\Get(
        path: '/api/v1/auth/me',
        summary: 'Get Current User',
        description: 'Retrieve the authenticated user\'s profile information.',
        operationId: 'getMe',
        tags: ['Authentication'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'User information',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                        new OA\Property(property: 'name', type: 'string', example: 'John Doe'),
                        new OA\Property(property: 'email', type: 'string', format: 'email', example: 'user@example.com'),
                        new OA\Property(property: 'email_verified_at', type: 'string', format: 'date-time', nullable: true),
                        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
                        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated - Invalid or missing authentication token',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
        ]
    )]
    public function __invoke(Request $request): JsonResponse
    {
        // Implementación en el controlador
    }
}
