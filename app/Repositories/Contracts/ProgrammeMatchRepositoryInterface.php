<?php

namespace App\Repositories\Contracts;

use App\Models\ProgrammeMatch;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ProgrammeMatchRepositoryInterface
{
    public function paginate(int $perPage = 15): LengthAwarePaginator;
    public function findById(int $id): ?ProgrammeMatch;
    public function create(array $data): ProgrammeMatch;
    public function update(int $id, array $data): ?ProgrammeMatch;
    public function delete(int $id): bool;
    public function forClub(string $clubSlug): Collection;
}
