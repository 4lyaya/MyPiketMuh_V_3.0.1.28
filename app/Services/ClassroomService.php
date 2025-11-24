<?php

namespace App\Services;

use App\Repositories\Contracts\ClassroomRepositoryInterface;
use App\Models\Classroom;
use Illuminate\Pagination\LengthAwarePaginator;

class ClassroomService
{
    public function __construct(
        private ClassroomRepositoryInterface $classroomRepository
    ) {}

    public function getAllClassrooms(): array
    {
        return [
            'classrooms' => $this->classroomRepository->getAllPaginated()
        ];
    }

    public function getClassroomForView(int $id): ?array
    {
        $classroom = $this->classroomRepository->findById($id);

        if (!$classroom) {
            return null;
        }

        return [
            'classroom' => $classroom
        ];
    }

    public function getClassroomForEdit(int $id): ?array
    {
        $classroom = $this->classroomRepository->findById($id);

        if (!$classroom) {
            return null;
        }

        return [
            'classroom' => $classroom
        ];
    }

    public function createClassroom(array $data): Classroom
    {
        return $this->classroomRepository->create($data);
    }

    public function updateClassroom(int $id, array $data): bool
    {
        $classroom = $this->classroomRepository->findById($id);

        if (!$classroom) {
            return false;
        }

        return $this->classroomRepository->update($classroom, $data);
    }

    public function deleteClassroom(int $id): bool
    {
        $classroom = $this->classroomRepository->findById($id);

        if (!$classroom) {
            return false;
        }

        return $this->classroomRepository->delete($classroom);
    }

    public function isClassroomNameUnique(string $name, ?int $excludeId = null): bool
    {
        $classroom = $this->classroomRepository->findByName($name);

        if (!$classroom) {
            return true;
        }

        if ($excludeId && $classroom->id === $excludeId) {
            return true;
        }

        return false;
    }
}
