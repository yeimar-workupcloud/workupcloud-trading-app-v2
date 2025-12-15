<?php

declare(strict_types=1);

namespace App\Domains\Identity\Authentication\Docs;

use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

/**
 * Trait que contiene la documentación OpenAPI para el endpoint de Sign Out.
 */
trait SignOutDoc
{
    /**
     * Documentación del endpoint POST /api/v1/auth/sign-out
     *
     * Revoca el token de acceso actual del usuario autenticado.
     */
    #[OA\Post(
        path: '/api/v1/auth/sign-out',
        summary: 'Sign Out',
        description: 'Revoke the current access token for the authenticated user. The token will no longer be valid for API requests.',
        operationId: 'signOut',
        tags: ['Authentication'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(
                response: 204,
                description: 'Successfully signed out - Token revoked',
                content: null
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated - Invalid or missing authentication token',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
        ]
    )]
    public function __invoke(Request $request)
    {
        // Implementación en el controlador
    }
}
