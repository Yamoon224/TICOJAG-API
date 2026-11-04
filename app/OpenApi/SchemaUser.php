<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'User', description: 'Utilisateur administrateur', type: 'object', properties: [new OA\Property(property: 'id', type: 'integer', example: 1), new OA\Property(property: 'name', type: 'string', example: 'Admin'), new OA\Property(property: 'email', type: 'string', format: 'email', example: 'admin@guinee-football.local'), new OA\Property(property: 'is_admin', type: 'boolean', example: true)])]
final class SchemaUser
{
}
