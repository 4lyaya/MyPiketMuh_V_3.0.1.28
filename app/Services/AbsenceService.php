<?php

namespace App\Services;

use App\Models\Absence;
use App\Models\Teacher;
use App\Models\Classroom;
use Illuminate\Pagination\LengthAwarePaginator;

class AbsenceService
{
    public function getAllAbsences(int $perPage = 10): LengthAwarePaginator
    {
        return Absence::with(['absentTeacher', 'substituteTeacher', 'classroom'])
            ->latest()
            ->paginate($perPage);
    }

    public function createAbsence(array $data): Absence
    {
        return Absence::create($data);
    }

    public function updateAbsence(Absence $absence, array $data): bool
    {
        return $absence->update($data);
    }

    public function deleteAbsence(Absence $absence): bool
    {
        return $absence->delete();
    }

    public function getFormData(): array
    {
        return [
            'teachers' => Teacher::all(),
            'classrooms' => Classroom::all()
        ];
    }
}
