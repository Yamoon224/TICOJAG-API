<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'Club', description: 'Club (identité, couleurs, réseaux sociaux, statistiques)', type: 'object', properties: [new OA\Property(property: 'id', type: 'integer', example: 1), new OA\Property(property: 'slug', type: 'string', example: 'jag'), new OA\Property(property: 'name', type: 'string', example: 'Jaguar Académie Guinée'), new OA\Property(property: 'acronym', type: 'string', example: 'JAG', nullable: true), new OA\Property(property: 'founded_at', type: 'string', format: 'date-time', example: '2024-08-28T00:00:00.000000Z', nullable: true), new OA\Property(property: 'city', type: 'string', example: 'Conakry, Guinée', nullable: true), new OA\Property(property: 'description', type: 'string', nullable: true), new OA\Property(property: 'description_en', type: 'string', nullable: true), new OA\Property(property: 'logo', type: 'string', example: '/images/jag-logo.png', nullable: true), new OA\Property(property: 'hero', type: 'string', example: '/images/jag-hero.png', nullable: true), new OA\Property(property: 'primary_color', type: 'string', example: '#CC0000', nullable: true), new OA\Property(property: 'secondary_color', type: 'string', example: '#8F0000', nullable: true), new OA\Property(property: 'social', type: 'object', nullable: true, properties: [new OA\Property(property: 'facebook', type: 'string'), new OA\Property(property: 'youtube', type: 'string'), new OA\Property(property: 'instagram', type: 'string')]), new OA\Property(property: 'stats', type: 'object', properties: [new OA\Property(property: 'teams_count', type: 'integer', example: 3), new OA\Property(property: 'players_count', type: 'integer', example: 6)]), new OA\Property(property: 'teams', type: 'array', items: new OA\Items(ref: '#/components/schemas/Team'))])]
final class SchemaClub
{
}
