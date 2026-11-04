<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\ClubMatch;
use App\Models\NewsArticle;
use App\Models\Player;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

/**
 * Page d'accueil de l'API : état du service, chiffres clés et liens utiles.
 */
class HomePageController extends Controller
{
    public function __invoke(): View
    {
        $database = true;
        $stats = ['clubs' => 0, 'players' => 0, 'matches' => 0, 'news' => 0];

        try {
            DB::connection()->getPdo();
            $stats = [
                'clubs' => Club::count(),
                'players' => Player::count(),
                'matches' => ClubMatch::count(),
                'news' => NewsArticle::count(),
            ];
        } catch (\Throwable) {
            $database = false;
        }

        $base = rtrim(config('app.url'), '/');

        return view('home', [
            'database' => $database,
            'stats' => $stats,
            'version' => 'v1',
            'apiUrl' => $base.'/api/v1',
            'docsUrl' => url('/api/documentation'),
            'specUrl' => url('/docs?api-docs.json'),
            'frontendUrl' => env('FRONTEND_URL', 'http://localhost:3000'),
            'adminUrl' => rtrim(env('FRONTEND_URL', 'http://localhost:3000'), '/').'/admin/login',
            'groups' => [
                ['Accueil', 'GET /home · /clubs/{club}/home · /footer'],
                ['Clubs', 'GET /clubs · /clubs/{club} · /clubs/{club}/players/{category}'],
                ['Actualités', 'GET /news · /clubs/{club}/actualites'],
                ['Matchs', 'GET /matches · /clubs/{club}/calendrier · /resultats'],
                ['Classement', 'GET /standings · /clubs/{club}/classement'],
                ['Billetterie', 'GET /tickets · /clubs/{club}/billets'],
                ['Boutique', 'GET /products · /clubs/{club}/boutique'],
                ['Palmarès & médias', 'GET /palmares · /media'],
            ],
        ]);
    }
}
