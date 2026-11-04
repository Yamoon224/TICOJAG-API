<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ClubMatchResource;
use App\Http\Resources\ClubResource;
use App\Http\Resources\NewsArticleResource;
use App\Http\Resources\PalmaresResource;
use App\Http\Resources\PlayerResource;
use App\Http\Resources\ShopProductResource;
use App\Models\Club;
use App\Models\ClubMatch;
use App\Models\NewsArticle;
use App\Models\Palmares;
use App\Models\Player;
use App\Models\ShopProduct;
use Illuminate\Http\JsonResponse;

/**
 * Endpoints d'agrégation pour les pages d'accueil (portail + page club),
 * pensés pour alimenter un carrousel "à la une", le compte à rebours du
 * prochain match, la boutique, les joueurs et le palmarès en un seul appel.
 */
class HomeController extends Controller
{
    /**
     * Accueil du portail (tous clubs).
     *
     * @group Accueil
     * @unauthenticated
     */
    public function portal(): JsonResponse
    {
        $clubs = Club::with('teams')->orderBy('id')->get();

        $featured = NewsArticle::with('club:id,slug,name,acronym,primary_color')
            ->where('is_published', true)
            ->orderByDesc('published_at')
            ->limit(6)
            ->get()
            ->map(fn (NewsArticle $a) => $this->newsWithClub($a));

        $upcoming = ClubMatch::with('club:id,slug,name,acronym,logo,primary_color')
            ->where('status', '!=', 'completed')
            ->whereDate('match_date', '>=', now()->toDateString())
            ->orderBy('match_date')->orderBy('match_time')
            ->limit(6)
            ->get()
            ->map(fn (ClubMatch $m) => $this->matchWithClub($m));

        $results = ClubMatch::with('club:id,slug,name,acronym,logo,primary_color')
            ->where('status', 'completed')
            ->orderByDesc('match_date')
            ->limit(6)
            ->get()
            ->map(fn (ClubMatch $m) => $this->matchWithClub($m));

        return response()->json([
            'data' => [
                'clubs' => ClubResource::collection($clubs)->resolve(),
                'featured_news' => $featured,
                'next_match' => $upcoming->first(),
                'upcoming_matches' => $upcoming->values(),
                'latest_results' => $results,
            ],
        ]);
    }

    /**
     * Accueil d'un club.
     *
     * @group Accueil
     * @unauthenticated
     *
     * @urlParam club string required Slug du club. Example: jag
     */
    public function club(Club $club): JsonResponse
    {
        $club->load('teams');

        $news = $club->newsArticles()
            ->where('is_published', true)
            ->orderByDesc('published_at')
            ->limit(9)
            ->get();

        $upcoming = $club->matches()
            ->where('status', '!=', 'completed')
            ->whereDate('match_date', '>=', now()->toDateString())
            ->orderBy('match_date')->orderBy('match_time')
            ->limit(5)
            ->get();

        $results = $club->matches()
            ->where('status', 'completed')
            ->orderByDesc('match_date')
            ->limit(5)
            ->get();

        $products = ShopProduct::where('club_id', $club->id)
            ->where('is_active', true)
            ->orderByDesc('is_new')->orderByDesc('id')
            ->limit(6)
            ->get();

        $players = Player::whereIn('team_id', $club->teams->pluck('id'))
            ->orderBy('number')
            ->limit(12)
            ->get();

        $palmares = Palmares::where('club_id', $club->id)
            ->orderByDesc('year')
            ->limit(8)
            ->get();

        return response()->json([
            'data' => [
                'club' => (new ClubResource($club))->resolve(),
                'featured_news' => NewsArticleResource::collection($news)->resolve(),
                'next_match' => $upcoming->first() ? (new ClubMatchResource($upcoming->first()))->resolve() : null,
                'upcoming_matches' => ClubMatchResource::collection($upcoming)->resolve(),
                'latest_results' => ClubMatchResource::collection($results)->resolve(),
                'products' => ShopProductResource::collection($products)->resolve(),
                'players' => PlayerResource::collection($players)->resolve(),
                'palmares' => PalmaresResource::collection($palmares)->resolve(),
            ],
        ]);
    }

    /**
     * Données du pied de page (trophées, effectif par poste, réseaux sociaux).
     * Sans club : synthèse du portail ; avec club : données du club.
     *
     * @group Accueil
     * @unauthenticated
     */
    public function footer(?Club $club = null): JsonResponse
    {
        $clubs = $club ? collect([$club]) : Club::with('teams')->orderBy('id')->get();
        $clubs->each->loadMissing('teams');

        $trophies = Palmares::query()
            ->when($club, fn ($q) => $q->where('club_id', $club->id))
            ->get()
            ->groupBy('competition')
            ->map(fn ($rows, $competition) => [
                'competition' => $competition,
                'count' => $rows->count(),
                'titles' => $rows->every(fn ($r) => in_array(mb_strtolower((string) $r->rank), ['1er', '1', 'champion', 'vainqueur'], true)),
            ])
            ->sortByDesc('count')
            ->values()
            ->take(6);

        $order = ['Gardien' => 1, 'Défenseur' => 2, 'Milieu' => 3, 'Attaquant' => 4];

        $squad = $clubs->map(function (Club $c) use ($order, $club) {
            $players = Player::with('team:id,category')
                ->whereIn('team_id', $c->teams->pluck('id'))
                ->orderBy('number')
                ->get()
                ->sortBy(fn ($p) => ($p->team?->category === 'Seniors' ? 0 : 1))
                ->values();

            $mk = fn ($p) => [
                'id' => $p->id,
                'name' => trim($p->first_name.' '.$p->last_name),
                'number' => $p->number,
            ];

            if ($club) {
                return $players->groupBy('position')
                    ->sortBy(fn ($rows, $pos) => $order[$pos] ?? 9)
                    ->map(fn ($rows, $pos) => [
                        'title' => $pos,
                        'players' => $rows->take(8)->map($mk)->values(),
                    ])->values()->all();
            }

            return [[
                'title' => $c->acronym ?? $c->name,
                'club' => $c->slug,
                'players' => $players->take(8)->map($mk)->values(),
            ]];
        })->flatten(1)->values();

        return response()->json([
            'data' => [
                'trophies' => $trophies,
                'squad' => $squad,
                'social' => $clubs->map(fn (Club $c) => [
                    'club' => $c->name,
                    'links' => $c->social ?? [],
                ])->values(),
                'clubs' => $clubs->map(fn (Club $c) => $this->clubBrief($c))->values(),
            ],
        ]);
    }

    private function newsWithClub(NewsArticle $article): array
    {
        return (new NewsArticleResource($article))->resolve() + [
            'club' => $this->clubBrief($article->club),
        ];
    }

    private function matchWithClub(ClubMatch $match): array
    {
        return (new ClubMatchResource($match))->resolve() + [
            'club' => $this->clubBrief($match->club),
        ];
    }

    private function clubBrief(?Club $club): ?array
    {
        if (! $club) {
            return null;
        }

        return [
            'slug' => $club->slug,
            'name' => $club->name,
            'acronym' => $club->acronym,
            'logo' => $club->logo,
            'primary_color' => $club->primary_color,
        ];
    }
}
