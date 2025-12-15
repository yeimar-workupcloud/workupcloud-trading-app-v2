<?php

declare(strict_types=1);

namespace App\Domains\Identity\User\Docs;

use OpenApi\Attributes as OA;

trait IdentityControllerDoc
{
    #[OA\Get(
        path: '/api/v1/users',
        description: 'Retrieve a list of users',
        summary: 'List users',
        security: [['bearerAuth' => []]],
        tags: ['Identity'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Users retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        'success' => new OA\Property(property: 'success', type: 'boolean', example: true),
                        'data' => new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(ref: '#/components/schemas/UserResource')
                        ),
                    ]
                )
            ),
        ]
    )]
    abstract public function index($action);

    #[OA\Get(
        path: '/api/v1/users/{user}',
        summary: 'Get user',
        description: 'Retrieve a specific user by ID',
        security: [['bearerAuth' => []]],
        tags: ['Identity'],
        parameters: [
            new OA\Parameter(
                name: 'user',
                description: 'User ID',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'User retrieved successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/UserResource')
            ),
        ]
    )]
    abstract public function show($user);

    #[OA\Put(
        path: '/api/v1/users/{user}',
        description: 'Update user profile information',
        summary: 'Update user',
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    'name' => new OA\Property(property: 'name', type: 'string', example: 'John Doe'),
                    'password' => new OA\Property(property: 'password', type: 'string', example: 'newpassword123'),
                ]
            )
        ),
        tags: ['Identity'],
        parameters: [
            new OA\Parameter(
                name: 'user',
                description: 'User ID',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'User profile updated successfully',
                content: new OA\JsonContent(
                    properties: [
                        'success' => new OA\Property(property: 'success', type: 'boolean', example: true),
                        'message' => new OA\Property(property: 'message', type: 'string', example: 'User profile updated successfully'),
                        'data' => new OA\Property(property: 'data', ref: '#/components/schemas/UserResource'),
                    ]
                )
            ),
        ]
    )]
    abstract public function update($request, $user, $action);
}
