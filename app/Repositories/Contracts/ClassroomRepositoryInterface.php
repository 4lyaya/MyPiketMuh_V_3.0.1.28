<?php

namespace App\Repositories\Contracts;

use App\Models\Classroom;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ClassroomRepositoryInterface
{
    public function getAll(): Collection;
    public function getAllPaginated(int $perPage = 10): LengthAwarePaginator;
    public function findById(int $id): ?Classroom;
    public function create(array $data): Classroom;
    public function update(Classroom $classroom, array $data): bool;
    public function delete(Classroom $classroom): bool;
    public function findByName(string $name): ?Classroom;
}
