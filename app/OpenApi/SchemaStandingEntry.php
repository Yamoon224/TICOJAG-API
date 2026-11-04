<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'StandingEntry', description: 'Ligne de classement', type: 'object', properties: [new OA\Property(property: 'position', type: 'integer', example: 1), new OA\Property(property: 'equipe', type: 'string', example: 'JAG'), new OA\Property(property: 'joues', type: 'integer', example: 10, nullable: true), new OA\Property(property: 'victoires', type: 'integer', example: 7, nullable: true), new OA\Property(property: 'nuls', type: 'integer', example: 2, nullable: true), new OA\Property(property: 'defaites', type: 'integer', example: 1, nullable: true), new OA\Property(property: 'butsPour', type: 'integer', example: 20, nullable: true), new OA\Property(property: 'butsContre', type: 'integer', example: 8, nullable: true), new OA\Property(property: 'gd', type: 'integer', example: 12, nullable: true), new OA\Property(property: 'points', type: 'integer', example: 23), new OA\Property(property: 'isClub', type: 'boolean', example: true)])]
final class SchemaStandingEntry
{
}
