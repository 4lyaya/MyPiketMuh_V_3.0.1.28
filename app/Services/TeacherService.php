<?php

namespace App\Services;

use App\Repositories\Contracts\TeacherRepositoryInterface;
use App\Models\Teacher;
use Illuminate\Pagination\LengthAwarePaginator;

class TeacherService
{
    public function __construct(
        private TeacherRepositoryInterface $teacherRepository
    ) {}

    public function getAllTeachers(): array
    {
        return [
            'teachers' => $this->teacherRepository->getAllPaginated()
        ];
    }

    public function getTeacherForView(int $id): ?array
    {
        $teacher = $this->teacherRepository->findById($id);

        if (!$teacher) {
            return null;
        }

        return [
            'teacher' => $teacher
        ];
    }

    public function getTeacherForEdit(int $id): ?array
    {
        $teacher = $this->teacherRepository->findById($id);

        if (!$teacher) {
            return null;
        }

        return [
            'teacher' => $teacher
        ];
    }

    public function createTeacher(array $data): Teacher
    {
        return $this->teacherRepository->create($data);
    }

    public function updateTeacher(int $id, array $data): bool
    {
        $teacher = $this->teacherRepository->findById($id);

        if (!$teacher) {
            return false;
        }

        return $this->teacherRepository->update($teacher, $data);
    }

    public function softDeleteTeacher(int $id): bool
    {
        $teacher = $this->teacherRepository->findById($id);

        if (!$teacher) {
            return false;
        }

        return $this->teacherRepository->delete($teacher);
    }

    public function restoreTeacher(int $id): bool
    {
        $teacher = $this->teacherRepository->findTrashedById($id);

        if (!$teacher) {
            return false;
        }

        return $this->teacherRepository->restore($teacher);
    }

    public function forceDeleteTeacher(int $id): bool
    {
        $teacher = $this->teacherRepository->findTrashedById($id);

        if (!$teacher) {
            return false;
        }

        return $this->teacherRepository->forceDelete($teacher);
    }

    public function isTeacherNameUnique(string $name, ?int $excludeId = null): bool
    {
        $teacher = $this->teacherRepository->findByName($name);

        if (!$teacher) {
            return true;
        }

        if ($excludeId && $teacher->id === $excludeId) {
            return true;
        }

        return false;
    }

    public function isTeacherPhoneUnique(string $phone, ?int $excludeId = null): bool
    {
        if (empty($phone)) {
            return true;
        }

        $teacher = $this->teacherRepository->findByPhone($phone);

        if (!$teacher) {
            return true;
        }

        if ($excludeId && $teacher->id === $excludeId) {
            return true;
        }

        return false;
    }

    public function getTeacherStatusOptions(): array
    {
        return [
            'kepala sekolah' => 'Kepala Sekolah',
            'guru' => 'Guru',
            'karyawan' => 'Karyawan'
        ];
    }
}
