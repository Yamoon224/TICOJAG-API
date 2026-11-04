<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'Message', description: 'Message d\'erreur', type: 'object', properties: [new OA\Property(property: 'message', type: 'string', example: 'Identifiants invalides.')])]
final class SchemaMessage
{
}
