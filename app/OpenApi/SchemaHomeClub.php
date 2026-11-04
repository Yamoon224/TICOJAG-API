<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'HomeClub', description: 'Données de l\'accueil d\'un club', type: 'object', properties: [new OA\Property(property: 'club', ref: '#/components/schemas/Club'), new OA\Property(property: 'featured_news', type: 'array', items: new OA\Items(ref: '#/components/schemas/NewsArticle')), new OA\Property(property: 'next_match', ref: '#/components/schemas/ClubMatch', nullable: true), new OA\Property(property: 'upcoming_matches', type: 'array', items: new OA\Items(ref: '#/components/schemas/ClubMatch')), new OA\Property(property: 'latest_results', type: 'array', items: new OA\Items(ref: '#/components/schemas/ClubMatch')), new OA\Property(property: 'products', type: 'array', items: new OA\Items(ref: '#/components/schemas/ShopProduct')), new OA\Property(property: 'players', type: 'array', items: new OA\Items(ref: '#/components/schemas/Player')), new OA\Property(property: 'palmares', type: 'array', items: new OA\Items(ref: '#/components/schemas/Palmares'))])]
final class SchemaHomeClub
{
}
