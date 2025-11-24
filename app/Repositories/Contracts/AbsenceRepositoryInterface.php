<?php

namespace App\Repositories\Contracts;

use App\Models\Absence;
use Illuminate\Pagination\LengthAwarePaginator;

interface AbsenceRepositoryInterface
{
    public function getAllWithRelations(array $relations, int $perPage = 10): LengthAwarePaginator;
    public function findWithRelations(int $id, array $relations): ?Absence;
    public function create(array $data): Absence;
    public function update(Absence $absence, array $data): bool;
    public function delete(Absence $absence): bool;
}
