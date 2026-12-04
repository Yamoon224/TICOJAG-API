<?php

namespace App\Repositories\Contracts;

use App\Models\TeamOfWeekEntry;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface TeamOfWeekEntryRepositoryInterface
{
    public function paginate(int $perPage = 15): LengthAwarePaginator;
    public function findById(int $id): ?TeamOfWeekEntry;
    public function create(array $data): TeamOfWeekEntry;
    public function update(int $id, array $data): ?TeamOfWeekEntry;
    public function delete(int $id): bool;
    public function forClub(string $clubSlug): Collection;
}
