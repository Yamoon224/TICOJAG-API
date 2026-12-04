<?php

namespace App\Repositories\Eloquent;

use App\Models\ProgrammeMatch;
use App\Repositories\Contracts\ProgrammeMatchRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class EloquentProgrammeMatchRepository implements ProgrammeMatchRepositoryInterface
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return ProgrammeMatch::query()->orderByDesc('id')->paginate($perPage);
    }

    public function findById(int $id): ?ProgrammeMatch
    {
        return ProgrammeMatch::query()->find($id);
    }

    public function create(array $data): ProgrammeMatch
    {
        return ProgrammeMatch::query()->create($data);
    }

    public function update(int $id, array $data): ?ProgrammeMatch
    {
        $item = ProgrammeMatch::query()->find($id);
        if (! $item) {
            return null;
        }
        $item->update($data);
        return $item->refresh();
    }

    public function delete(int $id): bool
    {
        return (bool) ProgrammeMatch::query()->whereKey($id)->delete();
    }

    public function forClub(string $clubSlug): Collection
    {
        return ProgrammeMatch::query()
            ->whereHas('club', fn ($query) => $query->where('slug', $clubSlug))
            ->orderByDesc('match_date')->orderBy('match_time')
            ->get();
    }
}
