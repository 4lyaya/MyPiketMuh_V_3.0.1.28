<?php

namespace App\Repositories\Contracts;

use App\Models\Teacher;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface TeacherRepositoryInterface
{
    public function getAll(): Collection;
    public function getAllPaginated(int $perPage = 10): LengthAwarePaginator;
    public function findById(int $id): ?Teacher;
    public function findTrashedById(int $id): ?Teacher;
    public function create(array $data): Teacher;
    public function update(Teacher $teacher, array $data): bool;
    public function delete(Teacher $teacher): bool;
    public function restore(Teacher $teacher): bool;
    public function forceDelete(Teacher $teacher): bool;
    public function findByName(string $name): ?Teacher;
    public function findByPhone(string $phone): ?Teacher;
    public function getAllWithTrashed(): Collection;
}
