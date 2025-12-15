<?php

declare(strict_types=1);

namespace App\Domains\Identity\Authentication\Docs;

use App\Http\Requests\Api\v1\Authentication\SignUpRequest;
use OpenApi\Attributes as OA;

/**
 * Trait que contiene la documentación OpenAPI para el endpoint de Sign Up.
 */
trait SignUpDoc
{
    /**
     * Documentación del endpoint POST /api/v1/auth/sign-up
     *
     * Registra un nuevo usuario y retorna un token de acceso.
     */
    #[OA\Post(
        path: '/api/v1/auth/sign-up',
        summary: 'Sign Up',
        description: 'Register a new user account. Returns an access token and user information upon successful registration.',
        operationId: 'signUp',
        tags: ['Authentication'],
        requestBody: new OA\RequestBody(
            required: true,
            description: 'User registration data',
            content: new OA\JsonContent(
                required: ['name', 'email', 'password', 'password_confirmation'],
                properties: [
                    new OA\Property(
                        property: 'name',
                        type: 'string',
                        example: 'John Doe',
                        description: 'Full name of the user',
                        maxLength: 255
                    ),
                    new OA\Property(
                        property: 'email',
                        type: 'string',
                        format: 'email',
                        example: 'john@example.com',
                        description: 'User email address (must be unique)',
                        maxLength: 255
                    ),
                    new OA\Property(
                        property: 'password',
                        type: 'string',
                        format: 'password',
                        example: 'SecurePass123!',
                        description: 'User password (minimum 8 characters, must contain mixed case, letters, numbers, and symbols)',
                        minLength: 8
                    ),
                    new OA\Property(
                        property: 'password_confirmation',
                        type: 'string',
                        format: 'password',
                        example: 'SecurePass123!',
                        description: 'Password confirmation (must match password)'
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'User created successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'name', type: 'string', example: 'John Doe'),
                                new OA\Property(property: 'email', type: 'string', format: 'email', example: 'john@example.com'),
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
                response: 422,
                description: 'Validation error - Invalid input data or email already exists',
                content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')
            ),
        ]
    )]
    public function __invoke(SignUpRequest $request)
    {
        // Implementación en el controlador
    }
}
