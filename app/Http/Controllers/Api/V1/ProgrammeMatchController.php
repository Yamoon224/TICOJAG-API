<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreProgrammeMatchRequest;
use App\Http\Requests\Api\V1\UpdateProgrammeMatchRequest;
use App\Http\Resources\ProgrammeMatchResource;
use App\Models\Club;
use App\Models\ProgrammeMatch;
use App\Repositories\Contracts\ProgrammeMatchRepositoryInterface;
use Illuminate\Http\Request;

class ProgrammeMatchController extends Controller
{
    public function __construct(private readonly ProgrammeMatchRepositoryInterface $repository) {}

    public function index(Request $request)
    {
        return ProgrammeMatchResource::collection($this->repository->paginate((int) $request->integer('per_page', 50)));
    }

    public function store(StoreProgrammeMatchRequest $request)
    {
        return (new ProgrammeMatchResource($this->repository->create($request->validated())))->response()->setStatusCode(201);
    }

    public function show(ProgrammeMatch $programme)
    {
        return new ProgrammeMatchResource($programme);
    }

    public function update(UpdateProgrammeMatchRequest $request, ProgrammeMatch $programme)
    {
        return new ProgrammeMatchResource($this->repository->update($programme->id, $request->validated()) ?? $programme);
    }

    public function destroy(ProgrammeMatch $programme)
    {
        $this->repository->delete($programme->id);

        return response()->noContent();
    }

    /**
     * Classement calcule automatiquement a partir des scores saisis dans le programme.
     * Un classement est produit apres chaque journee (cumul de tous les matchs joues jusqu'a la fin de cette journee).
     * Sans aucun score saisi, on retombe sur les classements saisis a la main.
     */
    public function clubClassement(Club $club)
    {
        $played = $this->repository->forClub($club->slug)
            ->filter(fn ($m) => ! is_null($m->home_score) && ! is_null($m->away_score))
            ->values();

        if ($played->isEmpty()) {
            return app(StandingEntryController::class)->clubStandings($club);
        }

        $result = $played->groupBy(fn ($m) => $m->competition.'|'.$m->season.'|'.$m->day_label)
            ->values()
            ->map(function ($journee) use ($played) {
                $first = $journee->first();
                $cutoff = $journee->max('match_date');

                $matches = $played->filter(fn ($m) => $m->competition === $first->competition
                    && $m->season === $first->season
                    && $m->match_date->lte($cutoff));

                $table = [];
                $logos = [];
                $add = function (string $team, ?string $logo, int $gf, int $ga) use (&$table, &$logos): void {
                    $row = $table[$team] ?? ['equipe' => $team, 'joues' => 0, 'victoires' => 0, 'nuls' => 0, 'defaites' => 0, 'butsPour' => 0, 'butsContre' => 0, 'points' => 0];
                    $row['joues']++;
                    $row['butsPour'] += $gf;
                    $row['butsContre'] += $ga;
                    if ($gf > $ga) { $row['victoires']++; $row['points'] += 3; }
                    elseif ($gf === $ga) { $row['nuls']++; $row['points'] += 1; }
                    else { $row['defaites']++; }
                    $table[$team] = $row;
                    if ($logo) { $logos[$team] = $logo; }
                };

                foreach ($matches->sortBy('match_date') as $m) {
                    $add($m->home_team, $m->home_logo, $m->home_score, $m->away_score);
                    $add($m->away_team, $m->away_logo, $m->away_score, $m->home_score);
                }

                $rows = collect($table)->map(fn ($r) => $r + [
                    'gd' => $r['butsPour'] - $r['butsContre'],
                    'logo' => $logos[$r['equipe']] ?? null,
                    'isClub' => false,
                ])->sort(function ($a, $b) {
                    return [$b['points'], $b['gd'], $b['butsPour'], $a['equipe']] <=> [$a['points'], $a['gd'], $a['butsPour'], $b['equipe']];
                })->values()->map(fn ($r, $i) => ['position' => $i + 1] + $r);

                return [
                    'competition' => $first->competition,
                    'categorie' => '',
                    'saison' => $first->season,
                    'journee' => $first->day_label,
                    '_date' => $cutoff->format('Y-m-d'),
                    'entrees' => $rows->values(),
                ];
            })
            ->sortByDesc('_date')
            ->map(fn ($g) => collect($g)->except('_date')->all())
            ->values();

        return response()->json($result);
    }

    /**
     * Programme du club : une entree par journee (la plus recente d'abord), matchs regroupes par jour.
     */
    public function clubProgramme(Club $club)
    {
        $entries = $this->repository->forClub($club->slug);

        return response()->json(
            $entries->groupBy(fn ($m) => $m->competition.'|'.$m->season.'|'.$m->day_label)
                ->values()
                ->map(function ($group) {
                    $first = $group->first();
                    $stadiums = $group->pluck('stadium')->filter()->unique()->values();

                    return [
                        'competition' => $first->competition,
                        'saison' => $first->season,
                        'journee' => $first->day_label,
                        'stade' => $stadiums->count() === 1 ? $stadiums->first() : null,
                        'jours' => $group->sortBy([['match_date', 'asc'], ['match_time', 'asc']])
                            ->groupBy(fn ($m) => $m->match_date->format('Y-m-d'))
                            ->map(fn ($day, $date) => [
                                'date' => $date,
                                'matchs' => $day->map(fn ($m) => [
                                    'id' => $m->id,
                                    'heure' => $m->match_time,
                                    'domicile' => $m->home_team,
                                    'logoDomicile' => $m->home_logo,
                                    'scoreDomicile' => $m->home_score,
                                    'scoreExterieur' => $m->away_score,
                                    'exterieur' => $m->away_team,
                                    'logoExterieur' => $m->away_logo,
                                    'stade' => $m->stadium,
                                ])->values(),
                            ])->values(),
                    ];
                })
        );
    }
}
