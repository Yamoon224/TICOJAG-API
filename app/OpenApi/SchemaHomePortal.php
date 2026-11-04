<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'HomePortal', description: 'Données de l\'accueil du portail', type: 'object', properties: [new OA\Property(property: 'clubs', type: 'array', items: new OA\Items(ref: '#/components/schemas/Club')), new OA\Property(property: 'featured_news', type: 'array', items: new OA\Items(ref: '#/components/schemas/NewsArticle')), new OA\Property(property: 'next_match', ref: '#/components/schemas/ClubMatch', nullable: true), new OA\Property(property: 'upcoming_matches', type: 'array', items: new OA\Items(ref: '#/components/schemas/ClubMatch')), new OA\Property(property: 'latest_results', type: 'array', items: new OA\Items(ref: '#/components/schemas/ClubMatch'))])]
final class SchemaHomePortal
{
}
