<?php

namespace App\Repositories;

use App\Models\Classroom;
use App\Repositories\Contracts\ClassroomRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ClassroomRepository implements ClassroomRepositoryInterface
{
    public function getAll(): Collection
    {
        return Classroom::all();
    }

    public function getAllPaginated(int $perPage = 10): LengthAwarePaginator
    {
        return Classroom::latest()->paginate($perPage);
    }

    public function findById(int $id): ?Classroom
    {
        return Classroom::find($id);
    }

    public function create(array $data): Classroom
    {
        return Classroom::create($data);
    }

    public function update(Classroom $classroom, array $data): bool
    {
        return $classroom->update($data);
    }

    public function delete(Classroom $classroom): bool
    {
        return $classroom->delete();
    }

    public function findByName(string $name): ?Classroom
    {
        return Classroom::where('name', $name)->first();
    }
}
