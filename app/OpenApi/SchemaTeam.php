<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'Team', description: 'Équipe d\'un club (catégorie)', type: 'object', properties: [new OA\Property(property: 'id', type: 'integer', example: 1), new OA\Property(property: 'club_id', type: 'integer', example: 1), new OA\Property(property: 'name', type: 'string', example: 'JAG Seniors'), new OA\Property(property: 'category', type: 'string', example: 'Seniors', enum: ['Cadets', 'Juniors', 'Seniors']), new OA\Property(property: 'coach', type: 'string', nullable: true), new OA\Property(property: 'players', type: 'array', items: new OA\Items(ref: '#/components/schemas/Player'))])]
final class SchemaTeam
{
}
