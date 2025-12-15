<?php

declare(strict_types=1);

namespace App\Domains\Identity\Authentication\Docs;

use App\Http\Requests\Api\v1\Authentication\SignInRequest;
use OpenApi\Attributes as OA;

/**
 * Trait que contiene la documentación OpenAPI para el endpoint de Sign In.
 */
trait SignInDoc
{
    /**
     * Documentación del endpoint POST /api/v1/auth/sign-in
     *
     * Autentica un usuario y retorna un token de acceso.
     */
    #[OA\Post(
        path: '/api/v1/auth/sign-in',
        summary: 'Sign In',
        description: 'Authenticate a user with email and password. Returns an access token and user information.',
        operationId: 'signIn',
        tags: ['Authentication'],
        requestBody: new OA\RequestBody(
            required: true,
            description: 'User credentials',
            content: new OA\JsonContent(
                required: ['email', 'password'],
                properties: [
                    new OA\Property(
                        property: 'email',
                        type: 'string',
                        format: 'email',
                        example: 'user@example.com',
                        description: 'User email address'
                    ),
                    new OA\Property(
                        property: 'password',
                        type: 'string',
                        format: 'password',
                        example: 'password123',
                        description: 'User password (minimum 8 characters)',
                        minLength: 8
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successful login',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'name', type: 'string', example: 'John Doe'),
                                new OA\Property(property: 'email', type: 'string', format: 'email', example: 'user@example.com'),
                                new OA\Property(
                                    property: 'token',
                                    type: 'object',
                                    properties: [
                                        new OA\Property(property: 'access_token', type: 'string', example: '1|abcdefghijklmnopqrstuvwxyz'),
                                        new OA\Property(property: 'token_type', type: 'string', example: 'Bearer'),
                                    ]
                                ),
                                new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
                                new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
                            ]
                        ),
                        new OA\Property(
                            property: '_links',
                            type: 'array',
                            items: new OA\Items(ref: '#/components/schemas/HateoasLink')
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Invalid credentials',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'The provided credentials are incorrect.'
                        ),
                        new OA\Property(
                            property: 'errors',
                            type: 'object',
                            properties: [
                                new OA\Property(
                                    property: 'email',
                                    type: 'array',
                                    items: new OA\Items(type: 'string', example: 'The provided credentials are incorrect.')
                                ),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error',
                content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')
            ),
        ]
    )]
    public function __invoke(SignInRequest $signInRequest)
    {
        // Implementación en el controlador
    }
}
