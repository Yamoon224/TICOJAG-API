<?php

use App\Http\Controllers\Api\V1\ClubController;
use App\Http\Controllers\Api\V1\ClubMatchController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\HomeController;
use App\Http\Controllers\Api\V1\MediaController;
use App\Http\Controllers\Api\V1\NewsArticleController;
use App\Http\Controllers\Api\V1\ShopProductController;
use App\Http\Controllers\Api\V1\StandingEntryController;
use App\Http\Controllers\Api\V1\TeamOfWeekEntryController;
use App\Http\Controllers\Api\V1\ProgrammeMatchController;
use App\Http\Controllers\Api\V1\PlayerController;
use App\Http\Controllers\Api\V1\PalmaresController;
use App\Http\Controllers\Api\V1\MatchTicketController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::post('auth/login', [AuthController::class, 'login']);

    Route::middleware(['auth:sanctum', 'admin'])->group(function (): void {
        Route::get('auth/me', [AuthController::class, 'me']);
        Route::post('auth/logout', [AuthController::class, 'logout']);

        Route::apiResource('clubs', ClubController::class)->except(['index', 'show']);
        Route::apiResource('players', PlayerController::class)->except(['index', 'show']);
        Route::apiResource('news', NewsArticleController::class)->except(['index', 'show']);
        Route::apiResource('matches', ClubMatchController::class)->except(['index', 'show']);
        Route::apiResource('standings', StandingEntryController::class)->except(['index', 'show']);
        Route::apiResource('team-of-week', TeamOfWeekEntryController::class)->except(['index', 'show'])->parameters(['team-of-week' => 'teamOfWeek']);
        Route::apiResource('programme', ProgrammeMatchController::class)->except(['index', 'show'])->parameters(['programme' => 'programme']);
        Route::apiResource('products', ShopProductController::class)->except(['index', 'show']);
        Route::apiResource('palmares', PalmaresController::class)->except(['index', 'show']);
        Route::apiResource('tickets', MatchTicketController::class)->except(['index', 'show']);

        Route::post('media', [MediaController::class, 'store']);
        Route::delete('media/{media}', [MediaController::class, 'destroy']);
    });

    Route::get('home', [HomeController::class, 'portal']);
    Route::get('clubs/{club}/home', [HomeController::class, 'club']);
    Route::get('footer', [HomeController::class, 'footer']);
    Route::get('clubs/{club}/footer', [HomeController::class, 'footer']);

    Route::apiResource('clubs', ClubController::class)->only(['index', 'show']);
    Route::get('clubs/{club}/players/{category}', [ClubController::class, 'playersByCategory']);
    Route::get('clubs/{club}/actualites', [NewsArticleController::class, 'clubArticles']);
    Route::get('clubs/{club}/calendrier', [ClubMatchController::class, 'clubCalendar']);
    Route::get('clubs/{club}/resultats', [ClubMatchController::class, 'clubResults']);
    Route::get('clubs/{club}/classement', [ProgrammeMatchController::class, 'clubClassement']);
    Route::get('clubs/{club}/equipe-type', [TeamOfWeekEntryController::class, 'clubTeams']);
    Route::get('clubs/{club}/programme', [ProgrammeMatchController::class, 'clubProgramme']);
    Route::get('clubs/{club}/boutique', [ShopProductController::class, 'clubProducts']);
    Route::get('clubs/{club}/palmares', [PalmaresController::class, 'clubPalmares']);
    Route::get('clubs/{club}/billets', [MatchTicketController::class, 'clubBillets']);

    Route::apiResource('players', PlayerController::class)->only(['index', 'show']);
    Route::apiResource('news', NewsArticleController::class)->only(['index', 'show']);
    Route::apiResource('matches', ClubMatchController::class)->only(['index', 'show']);
    Route::apiResource('standings', StandingEntryController::class)->only(['index', 'show']);
    Route::apiResource('team-of-week', TeamOfWeekEntryController::class)->only(['index', 'show'])->parameters(['team-of-week' => 'teamOfWeek']);
    Route::apiResource('programme', ProgrammeMatchController::class)->only(['index', 'show'])->parameters(['programme' => 'programme']);
    Route::apiResource('products', ShopProductController::class)->only(['index', 'show']);
    Route::apiResource('palmares', PalmaresController::class)->only(['index', 'show']);
    Route::apiResource('tickets', MatchTicketController::class)->only(['index', 'show']);

    Route::get('media', [MediaController::class, 'index']);
});
