<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'MatchTicket', description: 'Catégorie de billet d\'un match', type: 'object', properties: [new OA\Property(property: 'id', type: 'integer', example: 1), new OA\Property(property: 'club_match_id', type: 'integer', example: 1), new OA\Property(property: 'type', type: 'string', example: 'Tribune'), new OA\Property(property: 'price', type: 'string', example: '50 000 GNF'), new OA\Property(property: 'available', type: 'integer', example: 120), new OA\Property(property: 'total', type: 'integer', example: 500)])]
final class SchemaMatchTicket
{
}
