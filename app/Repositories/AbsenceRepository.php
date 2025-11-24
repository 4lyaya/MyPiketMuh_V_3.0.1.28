<?php

namespace App\Repositories;

use App\Models\Absence;
use App\Repositories\Contracts\AbsenceRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class AbsenceRepository implements AbsenceRepositoryInterface
{
    public function getAllWithRelations(array $relations, int $perPage = 10): LengthAwarePaginator
    {
        return Absence::with($relations)
            ->latest()
            ->paginate($perPage);
    }

    public function findWithRelations(int $id, array $relations): ?Absence
    {
        return Absence::with($relations)->find($id);
    }

    public function create(array $data): Absence
    {
        return Absence::create($data);
    }

    public function update(Absence $absence, array $data): bool
    {
        return $absence->update($data);
    }

    public function delete(Absence $absence): bool
    {
        return $absence->delete();
    }
}
