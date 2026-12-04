<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreTeamOfWeekEntryRequest;
use App\Http\Requests\Api\V1\UpdateTeamOfWeekEntryRequest;
use App\Http\Resources\TeamOfWeekEntryResource;
use App\Models\Club;
use App\Models\TeamOfWeekEntry;
use App\Repositories\Contracts\TeamOfWeekEntryRepositoryInterface;
use Illuminate\Http\Request;

class TeamOfWeekEntryController extends Controller
{
    public function __construct(private readonly TeamOfWeekEntryRepositoryInterface $repository) {}

    public function index(Request $request)
    {
        return TeamOfWeekEntryResource::collection($this->repository->paginate((int) $request->integer('per_page', 50)));
    }

    public function store(StoreTeamOfWeekEntryRequest $request)
    {
        $entry = $this->repository->create($request->validated());

        return (new TeamOfWeekEntryResource($entry))->response()->setStatusCode(201);
    }

    public function show(TeamOfWeekEntry $teamOfWeek)
    {
        return new TeamOfWeekEntryResource($teamOfWeek);
    }

    public function update(UpdateTeamOfWeekEntryRequest $request, TeamOfWeekEntry $teamOfWeek)
    {
        $entry = $this->repository->update($teamOfWeek->id, $request->validated());

        return new TeamOfWeekEntryResource($entry ?? $teamOfWeek);
    }

    public function destroy(TeamOfWeekEntry $teamOfWeek)
    {
        $this->repository->delete($teamOfWeek->id);

        return response()->noContent();
    }

    /**
     * Equipes types du club, regroupees par journee (la plus recente d'abord).
     */
    public function clubTeams(Club $club)
    {
        $entries = $this->repository->forClub($club->slug);

        return response()->json(
            $entries->groupBy(fn ($item) => $item->competition.'|'.$item->category.'|'.$item->season.'|'.$item->day_label)
                ->values()
                ->map(function ($group) {
                    $first = $group->first();

                    return [
                        'competition' => $first->competition,
                        'categorie' => $first->category,
                        'saison' => $first->season,
                        'journee' => $first->day_label,
                        'joueurs' => $group->sortBy([['line', 'asc'], ['sort_order', 'asc']])
                            ->map(fn ($e) => [
                                'id' => $e->id,
                                'nom' => $e->player_name,
                                'equipe' => $e->team_name,
                                'logo' => $e->team_logo,
                                'ligne' => $e->line,
                                'ordre' => $e->sort_order,
                            ])->values(),
                    ];
                })
        );
    }
}
