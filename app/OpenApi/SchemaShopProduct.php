<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'ShopProduct', description: 'Produit de la boutique', type: 'object', properties: [new OA\Property(property: 'id', type: 'integer', example: 1), new OA\Property(property: 'name', type: 'object', properties: [new OA\Property(property: 'fr', type: 'string', example: 'Maillot domicile 25/26'), new OA\Property(property: 'en', type: 'string', example: 'Home jersey 25/26')]), new OA\Property(property: 'category', type: 'string', example: 'jerseys'), new OA\Property(property: 'price', type: 'string', example: '150 000 GNF'), new OA\Property(property: 'image', type: 'string', example: '/images/shop/jag-jersey.jpg'), new OA\Property(property: 'isNew', type: 'boolean', example: true), new OA\Property(property: 'isSale', type: 'boolean', example: false), new OA\Property(property: 'oldPrice', type: 'string', nullable: true), new OA\Property(property: 'rating', type: 'integer', example: 5), new OA\Property(property: 'reviews', type: 'integer', example: 12)])]
final class SchemaShopProduct
{
}
