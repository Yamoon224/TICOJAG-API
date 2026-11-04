<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'Palmares', description: 'Distinction du palmarès', type: 'object', properties: [new OA\Property(property: 'id', type: 'integer', example: 1), new OA\Property(property: 'club_id', type: 'integer', example: 1), new OA\Property(property: 'competition', type: 'string', example: 'Coupe Rusal'), new OA\Property(property: 'annee', type: 'integer', example: 2005), new OA\Property(property: 'rang', type: 'string', example: '1er'), new OA\Property(property: 'description', type: 'string', nullable: true)])]
final class SchemaPalmares
{
}
