<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'ClubMatch', description: 'Match (format public)', type: 'object', properties: [new OA\Property(property: 'id', type: 'integer', example: 1), new OA\Property(property: 'date', type: 'string', format: 'date', example: '2026-11-07'), new OA\Property(property: 'heure', type: 'string', example: '13:30', nullable: true), new OA\Property(property: 'journee', type: 'string', example: 'J1', nullable: true), new OA\Property(property: 'adversaire', type: 'string', example: 'Satellite FC'), new OA\Property(property: 'competition', type: 'string', example: 'Ligue des Académies'), new OA\Property(property: 'lieu', type: 'string', example: 'Domicile', enum: ['Domicile', 'Extérieur']), new OA\Property(property: 'stade', type: 'string', nullable: true), new OA\Property(property: 'categorie', type: 'string', example: 'Seniors'), new OA\Property(property: 'status', type: 'string', example: 'scheduled', enum: ['scheduled', 'completed']), new OA\Property(property: 'scoreClub', type: 'integer', example: 2, nullable: true), new OA\Property(property: 'scoreAdv', type: 'integer', example: 1, nullable: true)])]
final class SchemaClubMatch
{
}
