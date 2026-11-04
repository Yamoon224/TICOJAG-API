<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

/**
 * Spécification OpenAPI 3 de l'API Guinée Football Clubs.
 * Générée avec `php artisan l5-swagger:generate`.
 */
#[OA\Info(version: '1.0.0', title: 'API Guinée Football Clubs', description: "API REST du portail Jaguar Académie Guinée (JAG) et Club Atlético de Colèah : actualités, calendrier, résultats, classements, billetterie, boutique, joueurs et palmarès.\n\nLes routes de lecture sont publiques. Les routes d'écriture exigent un token Sanctum administrateur obtenu via `POST /auth/login` (bouton **Authorize**).", contact: new OA\Contact(name: 'Guinée Football Clubs'))]
#[OA\Server(url: L5_SWAGGER_CONST_HOST, description: 'API v1')]
#[OA\SecurityScheme(securityScheme: 'sanctum', type: 'http', scheme: 'bearer', bearerFormat: 'Sanctum token', description: 'Token retourné par POST /auth/login')]
#[OA\Tag(name: 'Authentification', description: 'Connexion des administrateurs (Sanctum).')]
#[OA\Tag(name: 'Accueil', description: 'Agrégats pour les pages d\'accueil et le footer.')]
#[OA\Tag(name: 'Clubs', description: 'Clubs, équipes et effectifs.')]
#[OA\Tag(name: 'Actualités', description: 'Articles et actualités.')]
#[OA\Tag(name: 'Matchs', description: 'Calendrier et résultats.')]
#[OA\Tag(name: 'Classement', description: 'Classements par compétition.')]
#[OA\Tag(name: 'Boutique', description: 'Produits de la boutique officielle.')]
#[OA\Tag(name: 'Palmarès', description: 'Distinctions et trophées.')]
#[OA\Tag(name: 'Billetterie', description: 'Billets par match.')]
#[OA\Tag(name: 'Joueurs', description: 'Joueurs et photos.')]
#[OA\Tag(name: 'Médias', description: 'Photos et vidéos liées aux clubs ou joueurs.')]
final class OpenApiSpec
{
}
