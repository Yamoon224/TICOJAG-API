<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'FooterData', description: 'Données du pied de page', type: 'object', properties: [new OA\Property(property: 'trophies', type: 'array', items: new OA\Items(type: 'object', properties: [new OA\Property(property: 'competition', type: 'string'), new OA\Property(property: 'count', type: 'integer'), new OA\Property(property: 'titles', type: 'boolean')])), new OA\Property(property: 'squad', type: 'array', items: new OA\Items(type: 'object', properties: [new OA\Property(property: 'title', type: 'string', example: 'Gardien'), new OA\Property(property: 'club', type: 'string', nullable: true), new OA\Property(property: 'players', type: 'array', items: new OA\Items(type: 'object', properties: [new OA\Property(property: 'id', type: 'integer'), new OA\Property(property: 'name', type: 'string'), new OA\Property(property: 'number', type: 'integer', nullable: true)]))])), new OA\Property(property: 'social', type: 'array', items: new OA\Items(type: 'object', properties: [new OA\Property(property: 'club', type: 'string'), new OA\Property(property: 'links', type: 'object')])), new OA\Property(property: 'clubs', type: 'array', items: new OA\Items(ref: '#/components/schemas/ClubBrief'))])]
final class SchemaFooterData
{
}
