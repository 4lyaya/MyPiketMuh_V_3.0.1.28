<?php

namespace App\Repositories;

use App\Models\Teacher;
use App\Repositories\Contracts\TeacherRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class TeacherRepository implements TeacherRepositoryInterface
{
    public function getAll(): Collection
    {
        return Teacher::all();
    }

    public function getAllPaginated(int $perPage = 10): LengthAwarePaginator
    {
        return Teacher::latest()->paginate($perPage);
    }

    public function findById(int $id): ?Teacher
    {
        return Teacher::find($id);
    }

    public function findTrashedById(int $id): ?Teacher
    {
        return Teacher::withTrashed()->find($id);
    }

    public function create(array $data): Teacher
    {
        return Teacher::create($data);
    }

    public function update(Teacher $teacher, array $data): bool
    {
        return $teacher->update($data);
    }

    public function delete(Teacher $teacher): bool
    {
        return $teacher->delete();
    }

    public function restore(Teacher $teacher): bool
    {
        return $teacher->restore();
    }

    public function forceDelete(Teacher $teacher): bool
    {
        return $teacher->forceDelete();
    }

    public function findByName(string $name): ?Teacher
    {
        return Teacher::where('name', $name)->first();
    }

    public function findByPhone(string $phone): ?Teacher
    {
        return Teacher::where('phone', $phone)->first();
    }

    public function getAllWithTrashed(): Collection
    {
        return Teacher::withTrashed()->get();
    }
}
