<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'BilletInfo', description: 'Billet disponible (vue club)', type: 'object', properties: [new OA\Property(property: 'type', type: 'string', example: 'Tribune'), new OA\Property(property: 'prix', type: 'string', example: '50 000 GNF'), new OA\Property(property: 'disponible', type: 'integer', example: 120), new OA\Property(property: 'total', type: 'integer', example: 500)])]
final class SchemaBilletInfo
{
}
