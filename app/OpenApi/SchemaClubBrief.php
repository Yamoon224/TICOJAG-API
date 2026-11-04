<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'ClubBrief', description: 'Résumé d\'un club', type: 'object', properties: [new OA\Property(property: 'slug', type: 'string', example: 'jag'), new OA\Property(property: 'name', type: 'string'), new OA\Property(property: 'acronym', type: 'string', example: 'JAG', nullable: true), new OA\Property(property: 'logo', type: 'string', nullable: true), new OA\Property(property: 'primary_color', type: 'string', example: '#CC0000', nullable: true)])]
final class SchemaClubBrief
{
}
