<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'NewsArticle', description: 'Actualité (format public)', type: 'object', properties: [new OA\Property(property: 'id', type: 'integer', example: 1), new OA\Property(property: 'titre', type: 'string', example: 'Nouveau maillot domicile 25/26 dévoilé'), new OA\Property(property: 'contenu', type: 'string'), new OA\Property(property: 'image', type: 'string', example: '/images/jag-hero.png', nullable: true), new OA\Property(property: 'datePublication', type: 'string', format: 'date', example: '2025-04-10', nullable: true), new OA\Property(property: 'categorie', type: 'string', example: 'Club')])]
final class SchemaNewsArticle
{
}
