<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'Player', description: 'Joueur', type: 'object', properties: [new OA\Property(property: 'id', type: 'integer', example: 1), new OA\Property(property: 'number', type: 'integer', example: 10, nullable: true), new OA\Property(property: 'first_name', type: 'string', example: 'Mamadou'), new OA\Property(property: 'last_name', type: 'string', example: 'Diallo'), new OA\Property(property: 'full_name', type: 'string', example: 'Mamadou Diallo'), new OA\Property(property: 'date_of_birth', type: 'string', example: '2009-03-14', nullable: true), new OA\Property(property: 'position', type: 'string', example: 'Gardien', nullable: true), new OA\Property(property: 'height', type: 'string', example: '1.78 m', nullable: true), new OA\Property(property: 'photo', type: 'string', description: 'URL absolue de la photo', nullable: true), new OA\Property(property: 'team_id', type: 'integer', example: 1)])]
final class SchemaPlayer
{
}
