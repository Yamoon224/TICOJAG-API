<?php

namespace App\Repositories\Eloquent;

use App\Models\TeamOfWeekEntry;
use App\Repositories\Contracts\TeamOfWeekEntryRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class EloquentTeamOfWeekEntryRepository implements TeamOfWeekEntryRepositoryInterface
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return TeamOfWeekEntry::query()->orderByDesc('id')->paginate($perPage);
    }

    public function findById(int $id): ?TeamOfWeekEntry
    {
        return TeamOfWeekEntry::query()->find($id);
    }

    public function create(array $data): TeamOfWeekEntry
    {
        return TeamOfWeekEntry::query()->create($data);
    }

    public function update(int $id, array $data): ?TeamOfWeekEntry
    {
        $item = TeamOfWeekEntry::query()->find($id);
        if (! $item) {
            return null;
        }
        $item->update($data);
        return $item->refresh();
    }

    public function delete(int $id): bool
    {
        return (bool) TeamOfWeekEntry::query()->whereKey($id)->delete();
    }

    public function forClub(string $clubSlug): Collection
    {
        return TeamOfWeekEntry::query()
            ->whereHas('club', fn ($query) => $query->where('slug', $clubSlug))
            ->orderBy('category')
            ->orderByDesc('id')
            ->orderBy('line')
            ->orderBy('sort_order')
            ->get();
    }
}
