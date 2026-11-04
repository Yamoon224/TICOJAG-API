<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'Media', description: 'Média (photo, vidéo)', type: 'object', properties: [new OA\Property(property: 'id', type: 'integer', example: 1), new OA\Property(property: 'type', type: 'string', example: 'photo', nullable: true), new OA\Property(property: 'title', type: 'string', nullable: true), new OA\Property(property: 'url', type: 'string'), new OA\Property(property: 'meta', type: 'object', nullable: true), new OA\Property(property: 'mediable_type', type: 'string', example: 'club', enum: ['club', 'player']), new OA\Property(property: 'mediable_id', type: 'integer', example: 1), new OA\Property(property: 'created_at', type: 'string', format: 'date-time')])]
final class SchemaMedia
{
}
