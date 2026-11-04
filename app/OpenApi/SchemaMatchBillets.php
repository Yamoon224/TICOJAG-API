<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'MatchBillets', description: 'Billetterie d\'un match', type: 'object', properties: [new OA\Property(property: 'matchId', type: 'integer', example: 1), new OA\Property(property: 'adversaire', type: 'string'), new OA\Property(property: 'date', type: 'string', format: 'date'), new OA\Property(property: 'competition', type: 'string'), new OA\Property(property: 'stade', type: 'string', nullable: true), new OA\Property(property: 'categorie', type: 'string'), new OA\Property(property: 'billets', type: 'array', items: new OA\Items(ref: '#/components/schemas/BilletInfo'))])]
final class SchemaMatchBillets
{
}
