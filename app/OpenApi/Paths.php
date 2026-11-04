<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

/** Endpoints de l'API v1 (documentation uniquement, aucune logique). */
final class Paths
{
    #[OA\Post(path: '/auth/login', summary: 'Connexion administrateur', description: 'Retourne un token Sanctum pour un compte administrateur. Utilisez-le ensuite via le bouton « Authorize » (Bearer).', tags: ['Authentification'], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: ['email', 'password'], properties: [new OA\Property(property: 'email', type: 'string', format: 'email', example: 'admin@guinee-football.local'), new OA\Property(property: 'password', type: 'string', format: 'password', example: 'admin1234')])), responses: [new OA\Response(response: 200, description: 'Connexion réussie', content: new OA\JsonContent(properties: [new OA\Property(property: 'token', type: 'string', example: '1|xxxxxxxx'), new OA\Property(property: 'user', ref: '#/components/schemas/User')])), new OA\Response(response: 401, description: 'Identifiants invalides', content: new OA\JsonContent(ref: '#/components/schemas/Message')), new OA\Response(response: 403, description: 'Compte sans droits administrateur', content: new OA\JsonContent(ref: '#/components/schemas/Message')), new OA\Response(response: 422, description: 'Erreur de validation')])]
    public function post_auth_login(): void
    {
    }

    #[OA\Get(path: '/auth/me', summary: 'Utilisateur connecté', description: 'Retourne le profil de l\'administrateur authentifié.', tags: ['Authentification'], security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(properties: [new OA\Property(property: 'user', ref: '#/components/schemas/User')])), new OA\Response(response: 401, description: 'Non authentifié (token Sanctum manquant ou invalide)', content: new OA\JsonContent(ref: '#/components/schemas/Message')), new OA\Response(response: 403, description: 'Accès refusé (compte non administrateur)', content: new OA\JsonContent(ref: '#/components/schemas/Message'))])]
    public function get_auth_me(): void
    {
    }

    #[OA\Post(path: '/auth/logout', summary: 'Déconnexion', description: 'Révoque le token courant.', tags: ['Authentification'], security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Déconnecté'), new OA\Response(response: 401, description: 'Non authentifié (token Sanctum manquant ou invalide)', content: new OA\JsonContent(ref: '#/components/schemas/Message')), new OA\Response(response: 403, description: 'Accès refusé (compte non administrateur)', content: new OA\JsonContent(ref: '#/components/schemas/Message'))])]
    public function post_auth_logout(): void
    {
    }

    #[OA\Get(path: '/home', summary: 'Accueil du portail', description: 'Actualités à la une, prochain match, calendrier et derniers résultats de tous les clubs, en un seul appel.', tags: ['Accueil'], responses: [new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/HomePortal')]))])]
    public function get_home(): void
    {
    }

    #[OA\Get(path: '/clubs/{club}/home', summary: 'Accueil d\'un club', description: 'Actualités, prochain match, boutique, joueurs, résultats et palmarès d\'un club.', tags: ['Accueil'], parameters: [new OA\Parameter(name: 'club', in: 'path', required: true, description: 'Slug du club', schema: new OA\Schema(type: 'string', example: 'jag'))], responses: [new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/HomeClub')])), new OA\Response(response: 404, description: 'Ressource introuvable')])]
    public function get_clubs_club_home(): void
    {
    }

    #[OA\Get(path: '/footer', summary: 'Pied de page (portail)', description: 'Trophées, effectif par club et réseaux sociaux.', tags: ['Accueil'], responses: [new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/FooterData')]))])]
    public function get_footer(): void
    {
    }

    #[OA\Get(path: '/clubs/{club}/footer', summary: 'Pied de page d\'un club', description: 'Trophées, effectif par poste et réseaux sociaux.', tags: ['Accueil'], parameters: [new OA\Parameter(name: 'club', in: 'path', required: true, description: 'Slug du club', schema: new OA\Schema(type: 'string', example: 'jag'))], responses: [new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/FooterData')])), new OA\Response(response: 404, description: 'Ressource introuvable')])]
    public function get_clubs_club_footer(): void
    {
    }

    #[OA\Get(path: '/clubs', summary: 'Liste des clubs', description: 'Liste paginée. Utilisez `include=teams` pour inclure les équipes.', tags: ['Clubs'], parameters: [new OA\Parameter(name: 'per_page', in: 'query', required: false, description: 'Nombre d\'éléments par page', schema: new OA\Schema(type: 'integer', example: 15)), new OA\Parameter(name: 'include', in: 'query', required: false, description: 'Relations à inclure : teams, teams.players, media', schema: new OA\Schema(type: 'string', example: 'teams'))], responses: [new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/Club')), new OA\Property(property: 'links', type: 'object'), new OA\Property(property: 'meta', type: 'object', properties: [new OA\Property(property: 'current_page', type: 'integer'), new OA\Property(property: 'last_page', type: 'integer'), new OA\Property(property: 'per_page', type: 'integer'), new OA\Property(property: 'total', type: 'integer')])]))])]
    public function get_clubs(): void
    {
    }

    #[OA\Post(path: '/clubs', summary: 'Créer un club', tags: ['Clubs'], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: ['slug', 'name'], properties: [new OA\Property(property: 'slug', type: 'string', example: 'hafia-fc'), new OA\Property(property: 'name', type: 'string', example: 'Hafia FC'), new OA\Property(property: 'acronym', type: 'string', example: 'HFC'), new OA\Property(property: 'founded_at', type: 'string', format: 'date', example: '1951-01-01'), new OA\Property(property: 'city', type: 'string', example: 'Conakry'), new OA\Property(property: 'description', type: 'string'), new OA\Property(property: 'logo', type: 'string', format: 'uri'), new OA\Property(property: 'hero', type: 'string', format: 'uri'), new OA\Property(property: 'primary_color', type: 'string', example: '#CC0000'), new OA\Property(property: 'secondary_color', type: 'string', example: '#8F0000'), new OA\Property(property: 'social', type: 'object', nullable: true, properties: [new OA\Property(property: 'facebook', type: 'string'), new OA\Property(property: 'youtube', type: 'string'), new OA\Property(property: 'instagram', type: 'string')])])), security: [['sanctum' => []]], responses: [new OA\Response(response: 201, description: 'Créé', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/Club')])), new OA\Response(response: 422, description: 'Erreur de validation'), new OA\Response(response: 401, description: 'Non authentifié (token Sanctum manquant ou invalide)', content: new OA\JsonContent(ref: '#/components/schemas/Message')), new OA\Response(response: 403, description: 'Accès refusé (compte non administrateur)', content: new OA\JsonContent(ref: '#/components/schemas/Message'))])]
    public function post_clubs_store(): void
    {
    }

    #[OA\Get(path: '/clubs/{club}', summary: 'Détail d\'un club', tags: ['Clubs'], parameters: [new OA\Parameter(name: 'club', in: 'path', required: true, description: 'Slug du club', schema: new OA\Schema(type: 'string', example: 'jag')), new OA\Parameter(name: 'include', in: 'query', required: false, description: 'Relations à inclure', schema: new OA\Schema(type: 'string', example: 'teams'))], responses: [new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/Club')])), new OA\Response(response: 404, description: 'Ressource introuvable')])]
    public function get_clubs_club(): void
    {
    }

    #[OA\Put(path: '/clubs/{club}', summary: 'Modifier un club', description: 'Tous les champs sont optionnels.', tags: ['Clubs'], parameters: [new OA\Parameter(name: 'club', in: 'path', required: true, description: 'Slug du club', schema: new OA\Schema(type: 'string', example: 'jag'))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: [], properties: [new OA\Property(property: 'slug', type: 'string', example: 'hafia-fc'), new OA\Property(property: 'name', type: 'string', example: 'Hafia FC'), new OA\Property(property: 'acronym', type: 'string', example: 'HFC'), new OA\Property(property: 'founded_at', type: 'string', format: 'date', example: '1951-01-01'), new OA\Property(property: 'city', type: 'string', example: 'Conakry'), new OA\Property(property: 'description', type: 'string'), new OA\Property(property: 'logo', type: 'string', format: 'uri'), new OA\Property(property: 'hero', type: 'string', format: 'uri'), new OA\Property(property: 'primary_color', type: 'string', example: '#CC0000'), new OA\Property(property: 'secondary_color', type: 'string', example: '#8F0000'), new OA\Property(property: 'social', type: 'object', nullable: true, properties: [new OA\Property(property: 'facebook', type: 'string'), new OA\Property(property: 'youtube', type: 'string'), new OA\Property(property: 'instagram', type: 'string')])])), security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Modifié', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/Club')])), new OA\Response(response: 404, description: 'Ressource introuvable'), new OA\Response(response: 422, description: 'Erreur de validation'), new OA\Response(response: 401, description: 'Non authentifié (token Sanctum manquant ou invalide)', content: new OA\JsonContent(ref: '#/components/schemas/Message')), new OA\Response(response: 403, description: 'Accès refusé (compte non administrateur)', content: new OA\JsonContent(ref: '#/components/schemas/Message'))])]
    public function put_clubs_club(): void
    {
    }

    #[OA\Delete(path: '/clubs/{club}', summary: 'Supprimer un club', tags: ['Clubs'], parameters: [new OA\Parameter(name: 'club', in: 'path', required: true, description: 'Slug du club', schema: new OA\Schema(type: 'string', example: 'jag'))], security: [['sanctum' => []]], responses: [new OA\Response(response: 204, description: 'Supprimé'), new OA\Response(response: 404, description: 'Ressource introuvable'), new OA\Response(response: 401, description: 'Non authentifié (token Sanctum manquant ou invalide)', content: new OA\JsonContent(ref: '#/components/schemas/Message')), new OA\Response(response: 403, description: 'Accès refusé (compte non administrateur)', content: new OA\JsonContent(ref: '#/components/schemas/Message'))])]
    public function delete_clubs_club(): void
    {
    }

    #[OA\Get(path: '/clubs/{club}/players/{category}', summary: 'Joueurs d\'une catégorie', description: 'Joueurs de l\'équipe Cadets, Juniors ou Seniors d\'un club.', tags: ['Clubs'], parameters: [new OA\Parameter(name: 'club', in: 'path', required: true, description: 'Slug du club', schema: new OA\Schema(type: 'string', example: 'jag')), new OA\Parameter(name: 'category', in: 'path', required: true, description: 'Catégorie', schema: new OA\Schema(type: 'string', example: 'seniors', enum: ['cadets', 'juniors', 'seniors']))], responses: [new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/Player'))]))])]
    public function get_clubs_club_players_category(): void
    {
    }

    #[OA\Get(path: '/clubs/{club}/actualites', summary: 'Actualités d\'un club', tags: ['Actualités'], parameters: [new OA\Parameter(name: 'club', in: 'path', required: true, description: 'Slug du club', schema: new OA\Schema(type: 'string', example: 'jag'))], responses: [new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/NewsArticle'))]))])]
    public function get_clubs_club_actualites(): void
    {
    }

    #[OA\Get(path: '/clubs/{club}/calendrier', summary: 'Calendrier d\'un club (matchs à venir)', tags: ['Matchs'], parameters: [new OA\Parameter(name: 'club', in: 'path', required: true, description: 'Slug du club', schema: new OA\Schema(type: 'string', example: 'jag'))], responses: [new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/ClubMatch'))]))])]
    public function get_clubs_club_calendrier(): void
    {
    }

    #[OA\Get(path: '/clubs/{club}/resultats', summary: 'Résultats d\'un club', tags: ['Matchs'], parameters: [new OA\Parameter(name: 'club', in: 'path', required: true, description: 'Slug du club', schema: new OA\Schema(type: 'string', example: 'jag'))], responses: [new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/ClubMatch'))]))])]
    public function get_clubs_club_resultats(): void
    {
    }

    #[OA\Get(path: '/clubs/{club}/boutique', summary: 'Produits d\'un club', tags: ['Boutique'], parameters: [new OA\Parameter(name: 'club', in: 'path', required: true, description: 'Slug du club', schema: new OA\Schema(type: 'string', example: 'jag'))], responses: [new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/ShopProduct'))]))])]
    public function get_clubs_club_boutique(): void
    {
    }

    #[OA\Get(path: '/clubs/{club}/palmares', summary: 'Palmarès d\'un club', tags: ['Palmarès'], parameters: [new OA\Parameter(name: 'club', in: 'path', required: true, description: 'Slug du club', schema: new OA\Schema(type: 'string', example: 'jag'))], responses: [new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/Palmares'))]))])]
    public function get_clubs_club_palmares(): void
    {
    }

    #[OA\Get(path: '/clubs/{club}/billets', summary: 'Billets des matchs d\'un club', tags: ['Billetterie'], parameters: [new OA\Parameter(name: 'club', in: 'path', required: true, description: 'Slug du club', schema: new OA\Schema(type: 'string', example: 'jag'))], responses: [new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/MatchBillets'))]))])]
    public function get_clubs_club_billets(): void
    {
    }

    #[OA\Get(path: '/clubs/{club}/classement', summary: 'Classements d\'un club', description: 'Un groupe par compétition, catégorie et saison.', tags: ['Classement'], parameters: [new OA\Parameter(name: 'club', in: 'path', required: true, description: 'Slug du club', schema: new OA\Schema(type: 'string', example: 'jag'))], responses: [new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/StandingGroup'))]))])]
    public function get_clubs_club_classement(): void
    {
    }

    #[OA\Get(path: '/players', summary: 'Liste (joueurs)', description: 'Liste paginée.', tags: ['Joueurs'], parameters: [new OA\Parameter(name: 'per_page', in: 'query', required: false, description: 'Nombre d\'éléments par page', schema: new OA\Schema(type: 'integer', example: 15)), new OA\Parameter(name: 'team_id', in: 'query', required: false, description: 'Filtrer par équipe', schema: new OA\Schema(type: 'integer')), new OA\Parameter(name: 'club_slug', in: 'query', required: false, description: 'Filtrer par club (slug)', schema: new OA\Schema(type: 'string', example: 'jag'))], responses: [new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/Player')), new OA\Property(property: 'links', type: 'object'), new OA\Property(property: 'meta', type: 'object', properties: [new OA\Property(property: 'current_page', type: 'integer'), new OA\Property(property: 'last_page', type: 'integer'), new OA\Property(property: 'per_page', type: 'integer'), new OA\Property(property: 'total', type: 'integer')])]))])]
    public function get_players_index(): void
    {
    }

    #[OA\Post(path: '/players', summary: 'Créer un joueur', tags: ['Joueurs'], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: ['team_id', 'first_name', 'last_name'], properties: [new OA\Property(property: 'team_id', type: 'integer', example: 1), new OA\Property(property: 'number', type: 'integer', example: 10), new OA\Property(property: 'first_name', type: 'string', example: 'Mamadou'), new OA\Property(property: 'last_name', type: 'string', example: 'Diallo'), new OA\Property(property: 'date_of_birth', type: 'string', format: 'date', example: '2009-03-14'), new OA\Property(property: 'position', type: 'string', example: 'Gardien'), new OA\Property(property: 'height', type: 'string', example: '1.78 m'), new OA\Property(property: 'photo', type: 'string', description: 'URL ou fichier (multipart/form-data)')])), security: [['sanctum' => []]], responses: [new OA\Response(response: 201, description: 'Créé', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/Player')])), new OA\Response(response: 422, description: 'Erreur de validation'), new OA\Response(response: 401, description: 'Non authentifié (token Sanctum manquant ou invalide)', content: new OA\JsonContent(ref: '#/components/schemas/Message')), new OA\Response(response: 403, description: 'Accès refusé (compte non administrateur)', content: new OA\JsonContent(ref: '#/components/schemas/Message'))])]
    public function post_players_store(): void
    {
    }

    #[OA\Get(path: '/players/{id}', summary: 'Détail de un joueur', tags: ['Joueurs'], parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Identifiant', schema: new OA\Schema(type: 'integer', example: 1))], responses: [new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/Player')])), new OA\Response(response: 404, description: 'Ressource introuvable')])]
    public function get_players_show(): void
    {
    }

    #[OA\Put(path: '/players/{id}', summary: 'Modifier un joueur', description: 'Tous les champs sont optionnels.', tags: ['Joueurs'], parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Identifiant', schema: new OA\Schema(type: 'integer', example: 1))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: [], properties: [new OA\Property(property: 'team_id', type: 'integer', example: 1), new OA\Property(property: 'number', type: 'integer', example: 10), new OA\Property(property: 'first_name', type: 'string', example: 'Mamadou'), new OA\Property(property: 'last_name', type: 'string', example: 'Diallo'), new OA\Property(property: 'date_of_birth', type: 'string', format: 'date', example: '2009-03-14'), new OA\Property(property: 'position', type: 'string', example: 'Gardien'), new OA\Property(property: 'height', type: 'string', example: '1.78 m'), new OA\Property(property: 'photo', type: 'string', description: 'URL ou fichier (multipart/form-data)')])), security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Modifié', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/Player')])), new OA\Response(response: 404, description: 'Ressource introuvable'), new OA\Response(response: 422, description: 'Erreur de validation'), new OA\Response(response: 401, description: 'Non authentifié (token Sanctum manquant ou invalide)', content: new OA\JsonContent(ref: '#/components/schemas/Message')), new OA\Response(response: 403, description: 'Accès refusé (compte non administrateur)', content: new OA\JsonContent(ref: '#/components/schemas/Message'))])]
    public function put_players_update(): void
    {
    }

    #[OA\Delete(path: '/players/{id}', summary: 'Supprimer un joueur', tags: ['Joueurs'], parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Identifiant', schema: new OA\Schema(type: 'integer', example: 1))], security: [['sanctum' => []]], responses: [new OA\Response(response: 204, description: 'Supprimé'), new OA\Response(response: 404, description: 'Ressource introuvable'), new OA\Response(response: 401, description: 'Non authentifié (token Sanctum manquant ou invalide)', content: new OA\JsonContent(ref: '#/components/schemas/Message')), new OA\Response(response: 403, description: 'Accès refusé (compte non administrateur)', content: new OA\JsonContent(ref: '#/components/schemas/Message'))])]
    public function delete_players_destroy(): void
    {
    }

    #[OA\Get(path: '/news', summary: 'Liste (actualités)', description: 'Liste paginée.', tags: ['Actualités'], parameters: [new OA\Parameter(name: 'per_page', in: 'query', required: false, description: 'Nombre d\'éléments par page', schema: new OA\Schema(type: 'integer', example: 15))], responses: [new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/NewsArticle')), new OA\Property(property: 'links', type: 'object'), new OA\Property(property: 'meta', type: 'object', properties: [new OA\Property(property: 'current_page', type: 'integer'), new OA\Property(property: 'last_page', type: 'integer'), new OA\Property(property: 'per_page', type: 'integer'), new OA\Property(property: 'total', type: 'integer')])]))])]
    public function get_news_index(): void
    {
    }

    #[OA\Post(path: '/news', summary: 'Créer une actualité', tags: ['Actualités'], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: ['club_id', 'slug', 'title', 'content', 'category'], properties: [new OA\Property(property: 'club_id', type: 'integer', example: 1), new OA\Property(property: 'slug', type: 'string', example: 'mon-article'), new OA\Property(property: 'title', type: 'string'), new OA\Property(property: 'excerpt', type: 'string'), new OA\Property(property: 'content', type: 'string'), new OA\Property(property: 'image', type: 'string'), new OA\Property(property: 'category', type: 'string', example: 'Club'), new OA\Property(property: 'published_at', type: 'string', format: 'date-time'), new OA\Property(property: 'is_published', type: 'boolean', example: true)])), security: [['sanctum' => []]], responses: [new OA\Response(response: 201, description: 'Créé', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/NewsArticle')])), new OA\Response(response: 422, description: 'Erreur de validation'), new OA\Response(response: 401, description: 'Non authentifié (token Sanctum manquant ou invalide)', content: new OA\JsonContent(ref: '#/components/schemas/Message')), new OA\Response(response: 403, description: 'Accès refusé (compte non administrateur)', content: new OA\JsonContent(ref: '#/components/schemas/Message'))])]
    public function post_news_store(): void
    {
    }

    #[OA\Get(path: '/news/{id}', summary: 'Détail de une actualité', tags: ['Actualités'], parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Identifiant', schema: new OA\Schema(type: 'integer', example: 1))], responses: [new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/NewsArticle')])), new OA\Response(response: 404, description: 'Ressource introuvable')])]
    public function get_news_show(): void
    {
    }

    #[OA\Put(path: '/news/{id}', summary: 'Modifier une actualité', description: 'Tous les champs sont optionnels.', tags: ['Actualités'], parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Identifiant', schema: new OA\Schema(type: 'integer', example: 1))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: [], properties: [new OA\Property(property: 'club_id', type: 'integer', example: 1), new OA\Property(property: 'slug', type: 'string', example: 'mon-article'), new OA\Property(property: 'title', type: 'string'), new OA\Property(property: 'excerpt', type: 'string'), new OA\Property(property: 'content', type: 'string'), new OA\Property(property: 'image', type: 'string'), new OA\Property(property: 'category', type: 'string', example: 'Club'), new OA\Property(property: 'published_at', type: 'string', format: 'date-time'), new OA\Property(property: 'is_published', type: 'boolean', example: true)])), security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Modifié', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/NewsArticle')])), new OA\Response(response: 404, description: 'Ressource introuvable'), new OA\Response(response: 422, description: 'Erreur de validation'), new OA\Response(response: 401, description: 'Non authentifié (token Sanctum manquant ou invalide)', content: new OA\JsonContent(ref: '#/components/schemas/Message')), new OA\Response(response: 403, description: 'Accès refusé (compte non administrateur)', content: new OA\JsonContent(ref: '#/components/schemas/Message'))])]
    public function put_news_update(): void
    {
    }

    #[OA\Delete(path: '/news/{id}', summary: 'Supprimer une actualité', tags: ['Actualités'], parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Identifiant', schema: new OA\Schema(type: 'integer', example: 1))], security: [['sanctum' => []]], responses: [new OA\Response(response: 204, description: 'Supprimé'), new OA\Response(response: 404, description: 'Ressource introuvable'), new OA\Response(response: 401, description: 'Non authentifié (token Sanctum manquant ou invalide)', content: new OA\JsonContent(ref: '#/components/schemas/Message')), new OA\Response(response: 403, description: 'Accès refusé (compte non administrateur)', content: new OA\JsonContent(ref: '#/components/schemas/Message'))])]
    public function delete_news_destroy(): void
    {
    }

    #[OA\Get(path: '/matches', summary: 'Liste (matchs)', description: 'Liste paginée.', tags: ['Matchs'], parameters: [new OA\Parameter(name: 'per_page', in: 'query', required: false, description: 'Nombre d\'éléments par page', schema: new OA\Schema(type: 'integer', example: 15))], responses: [new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/ClubMatch')), new OA\Property(property: 'links', type: 'object'), new OA\Property(property: 'meta', type: 'object', properties: [new OA\Property(property: 'current_page', type: 'integer'), new OA\Property(property: 'last_page', type: 'integer'), new OA\Property(property: 'per_page', type: 'integer'), new OA\Property(property: 'total', type: 'integer')])]))])]
    public function get_matches_index(): void
    {
    }

    #[OA\Post(path: '/matches', summary: 'Créer un match', tags: ['Matchs'], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: ['club_id', 'category', 'opponent', 'competition', 'match_date', 'venue', 'status'], properties: [new OA\Property(property: 'club_id', type: 'integer', example: 1), new OA\Property(property: 'category', type: 'string', example: 'Seniors'), new OA\Property(property: 'opponent', type: 'string'), new OA\Property(property: 'competition', type: 'string'), new OA\Property(property: 'match_date', type: 'string', format: 'date', example: '2026-11-07'), new OA\Property(property: 'match_time', type: 'string', example: '13:30'), new OA\Property(property: 'day_label', type: 'string', example: 'J1'), new OA\Property(property: 'venue', type: 'string', example: 'Domicile'), new OA\Property(property: 'stadium', type: 'string'), new OA\Property(property: 'is_home', type: 'boolean', example: true), new OA\Property(property: 'status', type: 'string', example: 'scheduled', enum: ['scheduled', 'completed']), new OA\Property(property: 'club_score', type: 'integer'), new OA\Property(property: 'opponent_score', type: 'integer')])), security: [['sanctum' => []]], responses: [new OA\Response(response: 201, description: 'Créé', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/ClubMatch')])), new OA\Response(response: 422, description: 'Erreur de validation'), new OA\Response(response: 401, description: 'Non authentifié (token Sanctum manquant ou invalide)', content: new OA\JsonContent(ref: '#/components/schemas/Message')), new OA\Response(response: 403, description: 'Accès refusé (compte non administrateur)', content: new OA\JsonContent(ref: '#/components/schemas/Message'))])]
    public function post_matches_store(): void
    {
    }

    #[OA\Get(path: '/matches/{id}', summary: 'Détail de un match', tags: ['Matchs'], parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Identifiant', schema: new OA\Schema(type: 'integer', example: 1))], responses: [new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/ClubMatch')])), new OA\Response(response: 404, description: 'Ressource introuvable')])]
    public function get_matches_show(): void
    {
    }

    #[OA\Put(path: '/matches/{id}', summary: 'Modifier un match', description: 'Tous les champs sont optionnels.', tags: ['Matchs'], parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Identifiant', schema: new OA\Schema(type: 'integer', example: 1))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: [], properties: [new OA\Property(property: 'club_id', type: 'integer', example: 1), new OA\Property(property: 'category', type: 'string', example: 'Seniors'), new OA\Property(property: 'opponent', type: 'string'), new OA\Property(property: 'competition', type: 'string'), new OA\Property(property: 'match_date', type: 'string', format: 'date', example: '2026-11-07'), new OA\Property(property: 'match_time', type: 'string', example: '13:30'), new OA\Property(property: 'day_label', type: 'string', example: 'J1'), new OA\Property(property: 'venue', type: 'string', example: 'Domicile'), new OA\Property(property: 'stadium', type: 'string'), new OA\Property(property: 'is_home', type: 'boolean', example: true), new OA\Property(property: 'status', type: 'string', example: 'scheduled', enum: ['scheduled', 'completed']), new OA\Property(property: 'club_score', type: 'integer'), new OA\Property(property: 'opponent_score', type: 'integer')])), security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Modifié', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/ClubMatch')])), new OA\Response(response: 404, description: 'Ressource introuvable'), new OA\Response(response: 422, description: 'Erreur de validation'), new OA\Response(response: 401, description: 'Non authentifié (token Sanctum manquant ou invalide)', content: new OA\JsonContent(ref: '#/components/schemas/Message')), new OA\Response(response: 403, description: 'Accès refusé (compte non administrateur)', content: new OA\JsonContent(ref: '#/components/schemas/Message'))])]
    public function put_matches_update(): void
    {
    }

    #[OA\Delete(path: '/matches/{id}', summary: 'Supprimer un match', tags: ['Matchs'], parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Identifiant', schema: new OA\Schema(type: 'integer', example: 1))], security: [['sanctum' => []]], responses: [new OA\Response(response: 204, description: 'Supprimé'), new OA\Response(response: 404, description: 'Ressource introuvable'), new OA\Response(response: 401, description: 'Non authentifié (token Sanctum manquant ou invalide)', content: new OA\JsonContent(ref: '#/components/schemas/Message')), new OA\Response(response: 403, description: 'Accès refusé (compte non administrateur)', content: new OA\JsonContent(ref: '#/components/schemas/Message'))])]
    public function delete_matches_destroy(): void
    {
    }

    #[OA\Get(path: '/standings', summary: 'Liste (classement)', description: 'Liste paginée.', tags: ['Classement'], parameters: [new OA\Parameter(name: 'per_page', in: 'query', required: false, description: 'Nombre d\'éléments par page', schema: new OA\Schema(type: 'integer', example: 15))], responses: [new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/StandingEntry')), new OA\Property(property: 'links', type: 'object'), new OA\Property(property: 'meta', type: 'object', properties: [new OA\Property(property: 'current_page', type: 'integer'), new OA\Property(property: 'last_page', type: 'integer'), new OA\Property(property: 'per_page', type: 'integer'), new OA\Property(property: 'total', type: 'integer')])]))])]
    public function get_standings_index(): void
    {
    }

    #[OA\Post(path: '/standings', summary: 'Créer une ligne de classement', tags: ['Classement'], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: ['club_id', 'competition', 'category', 'season', 'position', 'team_name', 'points'], properties: [new OA\Property(property: 'club_id', type: 'integer', example: 1), new OA\Property(property: 'competition', type: 'string'), new OA\Property(property: 'category', type: 'string', example: 'Seniors'), new OA\Property(property: 'season', type: 'string', example: '2025/2026'), new OA\Property(property: 'position', type: 'integer', example: 1), new OA\Property(property: 'team_name', type: 'string'), new OA\Property(property: 'played', type: 'integer'), new OA\Property(property: 'wins', type: 'integer'), new OA\Property(property: 'draws', type: 'integer'), new OA\Property(property: 'losses', type: 'integer'), new OA\Property(property: 'goals_for', type: 'integer'), new OA\Property(property: 'goals_against', type: 'integer'), new OA\Property(property: 'points', type: 'integer'), new OA\Property(property: 'is_club', type: 'boolean', example: true)])), security: [['sanctum' => []]], responses: [new OA\Response(response: 201, description: 'Créé', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/StandingEntry')])), new OA\Response(response: 422, description: 'Erreur de validation'), new OA\Response(response: 401, description: 'Non authentifié (token Sanctum manquant ou invalide)', content: new OA\JsonContent(ref: '#/components/schemas/Message')), new OA\Response(response: 403, description: 'Accès refusé (compte non administrateur)', content: new OA\JsonContent(ref: '#/components/schemas/Message'))])]
    public function post_standings_store(): void
    {
    }

    #[OA\Get(path: '/standings/{id}', summary: 'Détail de une ligne de classement', tags: ['Classement'], parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Identifiant', schema: new OA\Schema(type: 'integer', example: 1))], responses: [new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/StandingEntry')])), new OA\Response(response: 404, description: 'Ressource introuvable')])]
    public function get_standings_show(): void
    {
    }

    #[OA\Put(path: '/standings/{id}', summary: 'Modifier une ligne de classement', description: 'Tous les champs sont optionnels.', tags: ['Classement'], parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Identifiant', schema: new OA\Schema(type: 'integer', example: 1))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: [], properties: [new OA\Property(property: 'club_id', type: 'integer', example: 1), new OA\Property(property: 'competition', type: 'string'), new OA\Property(property: 'category', type: 'string', example: 'Seniors'), new OA\Property(property: 'season', type: 'string', example: '2025/2026'), new OA\Property(property: 'position', type: 'integer', example: 1), new OA\Property(property: 'team_name', type: 'string'), new OA\Property(property: 'played', type: 'integer'), new OA\Property(property: 'wins', type: 'integer'), new OA\Property(property: 'draws', type: 'integer'), new OA\Property(property: 'losses', type: 'integer'), new OA\Property(property: 'goals_for', type: 'integer'), new OA\Property(property: 'goals_against', type: 'integer'), new OA\Property(property: 'points', type: 'integer'), new OA\Property(property: 'is_club', type: 'boolean', example: true)])), security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Modifié', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/StandingEntry')])), new OA\Response(response: 404, description: 'Ressource introuvable'), new OA\Response(response: 422, description: 'Erreur de validation'), new OA\Response(response: 401, description: 'Non authentifié (token Sanctum manquant ou invalide)', content: new OA\JsonContent(ref: '#/components/schemas/Message')), new OA\Response(response: 403, description: 'Accès refusé (compte non administrateur)', content: new OA\JsonContent(ref: '#/components/schemas/Message'))])]
    public function put_standings_update(): void
    {
    }

    #[OA\Delete(path: '/standings/{id}', summary: 'Supprimer une ligne de classement', tags: ['Classement'], parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Identifiant', schema: new OA\Schema(type: 'integer', example: 1))], security: [['sanctum' => []]], responses: [new OA\Response(response: 204, description: 'Supprimé'), new OA\Response(response: 404, description: 'Ressource introuvable'), new OA\Response(response: 401, description: 'Non authentifié (token Sanctum manquant ou invalide)', content: new OA\JsonContent(ref: '#/components/schemas/Message')), new OA\Response(response: 403, description: 'Accès refusé (compte non administrateur)', content: new OA\JsonContent(ref: '#/components/schemas/Message'))])]
    public function delete_standings_destroy(): void
    {
    }

    #[OA\Get(path: '/products', summary: 'Liste (boutique)', description: 'Liste paginée.', tags: ['Boutique'], parameters: [new OA\Parameter(name: 'per_page', in: 'query', required: false, description: 'Nombre d\'éléments par page', schema: new OA\Schema(type: 'integer', example: 15))], responses: [new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/ShopProduct')), new OA\Property(property: 'links', type: 'object'), new OA\Property(property: 'meta', type: 'object', properties: [new OA\Property(property: 'current_page', type: 'integer'), new OA\Property(property: 'last_page', type: 'integer'), new OA\Property(property: 'per_page', type: 'integer'), new OA\Property(property: 'total', type: 'integer')])]))])]
    public function get_products_index(): void
    {
    }

    #[OA\Post(path: '/products', summary: 'Créer un produit', tags: ['Boutique'], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: ['club_id', 'slug', 'name_fr', 'name_en', 'category', 'price', 'image'], properties: [new OA\Property(property: 'club_id', type: 'integer', example: 1), new OA\Property(property: 'slug', type: 'string', example: 'jag-home-jersey'), new OA\Property(property: 'name_fr', type: 'string'), new OA\Property(property: 'name_en', type: 'string'), new OA\Property(property: 'category', type: 'string', example: 'jerseys'), new OA\Property(property: 'price', type: 'string', example: '150 000 GNF'), new OA\Property(property: 'image', type: 'string'), new OA\Property(property: 'is_new', type: 'boolean'), new OA\Property(property: 'is_sale', type: 'boolean'), new OA\Property(property: 'old_price', type: 'string'), new OA\Property(property: 'rating', type: 'integer', example: 5), new OA\Property(property: 'reviews', type: 'integer', example: 0), new OA\Property(property: 'is_active', type: 'boolean', example: true)])), security: [['sanctum' => []]], responses: [new OA\Response(response: 201, description: 'Créé', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/ShopProduct')])), new OA\Response(response: 422, description: 'Erreur de validation'), new OA\Response(response: 401, description: 'Non authentifié (token Sanctum manquant ou invalide)', content: new OA\JsonContent(ref: '#/components/schemas/Message')), new OA\Response(response: 403, description: 'Accès refusé (compte non administrateur)', content: new OA\JsonContent(ref: '#/components/schemas/Message'))])]
    public function post_products_store(): void
    {
    }

    #[OA\Get(path: '/products/{id}', summary: 'Détail de un produit', tags: ['Boutique'], parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Identifiant', schema: new OA\Schema(type: 'integer', example: 1))], responses: [new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/ShopProduct')])), new OA\Response(response: 404, description: 'Ressource introuvable')])]
    public function get_products_show(): void
    {
    }

    #[OA\Put(path: '/products/{id}', summary: 'Modifier un produit', description: 'Tous les champs sont optionnels.', tags: ['Boutique'], parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Identifiant', schema: new OA\Schema(type: 'integer', example: 1))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: [], properties: [new OA\Property(property: 'club_id', type: 'integer', example: 1), new OA\Property(property: 'slug', type: 'string', example: 'jag-home-jersey'), new OA\Property(property: 'name_fr', type: 'string'), new OA\Property(property: 'name_en', type: 'string'), new OA\Property(property: 'category', type: 'string', example: 'jerseys'), new OA\Property(property: 'price', type: 'string', example: '150 000 GNF'), new OA\Property(property: 'image', type: 'string'), new OA\Property(property: 'is_new', type: 'boolean'), new OA\Property(property: 'is_sale', type: 'boolean'), new OA\Property(property: 'old_price', type: 'string'), new OA\Property(property: 'rating', type: 'integer', example: 5), new OA\Property(property: 'reviews', type: 'integer', example: 0), new OA\Property(property: 'is_active', type: 'boolean', example: true)])), security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Modifié', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/ShopProduct')])), new OA\Response(response: 404, description: 'Ressource introuvable'), new OA\Response(response: 422, description: 'Erreur de validation'), new OA\Response(response: 401, description: 'Non authentifié (token Sanctum manquant ou invalide)', content: new OA\JsonContent(ref: '#/components/schemas/Message')), new OA\Response(response: 403, description: 'Accès refusé (compte non administrateur)', content: new OA\JsonContent(ref: '#/components/schemas/Message'))])]
    public function put_products_update(): void
    {
    }

    #[OA\Delete(path: '/products/{id}', summary: 'Supprimer un produit', tags: ['Boutique'], parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Identifiant', schema: new OA\Schema(type: 'integer', example: 1))], security: [['sanctum' => []]], responses: [new OA\Response(response: 204, description: 'Supprimé'), new OA\Response(response: 404, description: 'Ressource introuvable'), new OA\Response(response: 401, description: 'Non authentifié (token Sanctum manquant ou invalide)', content: new OA\JsonContent(ref: '#/components/schemas/Message')), new OA\Response(response: 403, description: 'Accès refusé (compte non administrateur)', content: new OA\JsonContent(ref: '#/components/schemas/Message'))])]
    public function delete_products_destroy(): void
    {
    }

    #[OA\Get(path: '/palmares', summary: 'Liste (palmarès)', description: 'Liste paginée.', tags: ['Palmarès'], parameters: [new OA\Parameter(name: 'per_page', in: 'query', required: false, description: 'Nombre d\'éléments par page', schema: new OA\Schema(type: 'integer', example: 15))], responses: [new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/Palmares')), new OA\Property(property: 'links', type: 'object'), new OA\Property(property: 'meta', type: 'object', properties: [new OA\Property(property: 'current_page', type: 'integer'), new OA\Property(property: 'last_page', type: 'integer'), new OA\Property(property: 'per_page', type: 'integer'), new OA\Property(property: 'total', type: 'integer')])]))])]
    public function get_palmares_index(): void
    {
    }

    #[OA\Post(path: '/palmares', summary: 'Créer une distinction', tags: ['Palmarès'], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: ['club_id', 'competition', 'year', 'rank'], properties: [new OA\Property(property: 'club_id', type: 'integer', example: 1), new OA\Property(property: 'competition', type: 'string'), new OA\Property(property: 'year', type: 'integer', example: 2025), new OA\Property(property: 'rank', type: 'string', example: '1er'), new OA\Property(property: 'description', type: 'string')])), security: [['sanctum' => []]], responses: [new OA\Response(response: 201, description: 'Créé', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/Palmares')])), new OA\Response(response: 422, description: 'Erreur de validation'), new OA\Response(response: 401, description: 'Non authentifié (token Sanctum manquant ou invalide)', content: new OA\JsonContent(ref: '#/components/schemas/Message')), new OA\Response(response: 403, description: 'Accès refusé (compte non administrateur)', content: new OA\JsonContent(ref: '#/components/schemas/Message'))])]
    public function post_palmares_store(): void
    {
    }

    #[OA\Get(path: '/palmares/{id}', summary: 'Détail de une distinction', tags: ['Palmarès'], parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Identifiant', schema: new OA\Schema(type: 'integer', example: 1))], responses: [new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/Palmares')])), new OA\Response(response: 404, description: 'Ressource introuvable')])]
    public function get_palmares_show(): void
    {
    }

    #[OA\Put(path: '/palmares/{id}', summary: 'Modifier une distinction', description: 'Tous les champs sont optionnels.', tags: ['Palmarès'], parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Identifiant', schema: new OA\Schema(type: 'integer', example: 1))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: [], properties: [new OA\Property(property: 'club_id', type: 'integer', example: 1), new OA\Property(property: 'competition', type: 'string'), new OA\Property(property: 'year', type: 'integer', example: 2025), new OA\Property(property: 'rank', type: 'string', example: '1er'), new OA\Property(property: 'description', type: 'string')])), security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Modifié', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/Palmares')])), new OA\Response(response: 404, description: 'Ressource introuvable'), new OA\Response(response: 422, description: 'Erreur de validation'), new OA\Response(response: 401, description: 'Non authentifié (token Sanctum manquant ou invalide)', content: new OA\JsonContent(ref: '#/components/schemas/Message')), new OA\Response(response: 403, description: 'Accès refusé (compte non administrateur)', content: new OA\JsonContent(ref: '#/components/schemas/Message'))])]
    public function put_palmares_update(): void
    {
    }

    #[OA\Delete(path: '/palmares/{id}', summary: 'Supprimer une distinction', tags: ['Palmarès'], parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Identifiant', schema: new OA\Schema(type: 'integer', example: 1))], security: [['sanctum' => []]], responses: [new OA\Response(response: 204, description: 'Supprimé'), new OA\Response(response: 404, description: 'Ressource introuvable'), new OA\Response(response: 401, description: 'Non authentifié (token Sanctum manquant ou invalide)', content: new OA\JsonContent(ref: '#/components/schemas/Message')), new OA\Response(response: 403, description: 'Accès refusé (compte non administrateur)', content: new OA\JsonContent(ref: '#/components/schemas/Message'))])]
    public function delete_palmares_destroy(): void
    {
    }

    #[OA\Get(path: '/tickets', summary: 'Liste (billetterie)', description: 'Liste paginée.', tags: ['Billetterie'], parameters: [new OA\Parameter(name: 'per_page', in: 'query', required: false, description: 'Nombre d\'éléments par page', schema: new OA\Schema(type: 'integer', example: 15))], responses: [new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/MatchTicket')), new OA\Property(property: 'links', type: 'object'), new OA\Property(property: 'meta', type: 'object', properties: [new OA\Property(property: 'current_page', type: 'integer'), new OA\Property(property: 'last_page', type: 'integer'), new OA\Property(property: 'per_page', type: 'integer'), new OA\Property(property: 'total', type: 'integer')])]))])]
    public function get_tickets_index(): void
    {
    }

    #[OA\Post(path: '/tickets', summary: 'Créer une catégorie de billet', tags: ['Billetterie'], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: ['club_match_id', 'type', 'price', 'available', 'total'], properties: [new OA\Property(property: 'club_match_id', type: 'integer', example: 1), new OA\Property(property: 'type', type: 'string', example: 'Tribune'), new OA\Property(property: 'price', type: 'string', example: '50 000 GNF'), new OA\Property(property: 'available', type: 'integer', example: 120), new OA\Property(property: 'total', type: 'integer', example: 500)])), security: [['sanctum' => []]], responses: [new OA\Response(response: 201, description: 'Créé', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/MatchTicket')])), new OA\Response(response: 422, description: 'Erreur de validation'), new OA\Response(response: 401, description: 'Non authentifié (token Sanctum manquant ou invalide)', content: new OA\JsonContent(ref: '#/components/schemas/Message')), new OA\Response(response: 403, description: 'Accès refusé (compte non administrateur)', content: new OA\JsonContent(ref: '#/components/schemas/Message'))])]
    public function post_tickets_store(): void
    {
    }

    #[OA\Get(path: '/tickets/{id}', summary: 'Détail de une catégorie de billet', tags: ['Billetterie'], parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Identifiant', schema: new OA\Schema(type: 'integer', example: 1))], responses: [new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/MatchTicket')])), new OA\Response(response: 404, description: 'Ressource introuvable')])]
    public function get_tickets_show(): void
    {
    }

    #[OA\Put(path: '/tickets/{id}', summary: 'Modifier une catégorie de billet', description: 'Tous les champs sont optionnels.', tags: ['Billetterie'], parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Identifiant', schema: new OA\Schema(type: 'integer', example: 1))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: [], properties: [new OA\Property(property: 'club_match_id', type: 'integer', example: 1), new OA\Property(property: 'type', type: 'string', example: 'Tribune'), new OA\Property(property: 'price', type: 'string', example: '50 000 GNF'), new OA\Property(property: 'available', type: 'integer', example: 120), new OA\Property(property: 'total', type: 'integer', example: 500)])), security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Modifié', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/MatchTicket')])), new OA\Response(response: 404, description: 'Ressource introuvable'), new OA\Response(response: 422, description: 'Erreur de validation'), new OA\Response(response: 401, description: 'Non authentifié (token Sanctum manquant ou invalide)', content: new OA\JsonContent(ref: '#/components/schemas/Message')), new OA\Response(response: 403, description: 'Accès refusé (compte non administrateur)', content: new OA\JsonContent(ref: '#/components/schemas/Message'))])]
    public function put_tickets_update(): void
    {
    }

    #[OA\Delete(path: '/tickets/{id}', summary: 'Supprimer une catégorie de billet', tags: ['Billetterie'], parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Identifiant', schema: new OA\Schema(type: 'integer', example: 1))], security: [['sanctum' => []]], responses: [new OA\Response(response: 204, description: 'Supprimé'), new OA\Response(response: 404, description: 'Ressource introuvable'), new OA\Response(response: 401, description: 'Non authentifié (token Sanctum manquant ou invalide)', content: new OA\JsonContent(ref: '#/components/schemas/Message')), new OA\Response(response: 403, description: 'Accès refusé (compte non administrateur)', content: new OA\JsonContent(ref: '#/components/schemas/Message'))])]
    public function delete_tickets_destroy(): void
    {
    }

    #[OA\Get(path: '/media', summary: 'Liste des médias', description: 'Filtrable par entité liée.', tags: ['Médias'], parameters: [new OA\Parameter(name: 'mediable_type', in: 'query', required: false, description: 'Type d\'entité', schema: new OA\Schema(type: 'string', example: 'club', enum: ['club', 'player'])), new OA\Parameter(name: 'mediable_id', in: 'query', required: false, description: 'Identifiant de l\'entité', schema: new OA\Schema(type: 'integer', example: 1))], responses: [new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/Media'))]))])]
    public function get_media(): void
    {
    }

    #[OA\Post(path: '/media', summary: 'Ajouter un média', tags: ['Médias'], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: ['mediable_type', 'mediable_id', 'url'], properties: [new OA\Property(property: 'mediable_type', type: 'string', example: 'club', enum: ['club', 'player']), new OA\Property(property: 'mediable_id', type: 'integer', example: 1), new OA\Property(property: 'type', type: 'string', example: 'photo'), new OA\Property(property: 'title', type: 'string'), new OA\Property(property: 'url', type: 'string', format: 'uri'), new OA\Property(property: 'meta', type: 'object')])), security: [['sanctum' => []]], responses: [new OA\Response(response: 201, description: 'Créé', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/Media')])), new OA\Response(response: 422, description: 'Erreur de validation'), new OA\Response(response: 401, description: 'Non authentifié (token Sanctum manquant ou invalide)', content: new OA\JsonContent(ref: '#/components/schemas/Message')), new OA\Response(response: 403, description: 'Accès refusé (compte non administrateur)', content: new OA\JsonContent(ref: '#/components/schemas/Message'))])]
    public function post_media_store(): void
    {
    }

    #[OA\Delete(path: '/media/{id}', summary: 'Supprimer un média', tags: ['Médias'], parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Identifiant du média', schema: new OA\Schema(type: 'integer', example: 1))], security: [['sanctum' => []]], responses: [new OA\Response(response: 204, description: 'Supprimé'), new OA\Response(response: 404, description: 'Ressource introuvable'), new OA\Response(response: 401, description: 'Non authentifié (token Sanctum manquant ou invalide)', content: new OA\JsonContent(ref: '#/components/schemas/Message')), new OA\Response(response: 403, description: 'Accès refusé (compte non administrateur)', content: new OA\JsonContent(ref: '#/components/schemas/Message'))])]
    public function delete_media_destroy(): void
    {
    }
}
