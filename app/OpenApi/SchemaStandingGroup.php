<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'StandingGroup', description: 'Classement d\'une compétition', type: 'object', properties: [new OA\Property(property: 'competition', type: 'string', example: 'Ligue des Académies'), new OA\Property(property: 'categorie', type: 'string', example: 'Seniors'), new OA\Property(property: 'saison', type: 'string', example: '2025/2026'), new OA\Property(property: 'entrees', type: 'array', items: new OA\Items(ref: '#/components/schemas/StandingEntry'))])]
final class SchemaStandingGroup
{
}
