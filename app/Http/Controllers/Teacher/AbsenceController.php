<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\Absence\StoreAbsenceRequest;
use App\Http\Requests\Absence\UpdateAbsenceRequest;
use App\Services\AbsenceService;
use App\Services\PermissionService;
use App\Repositories\Contracts\AbsenceRepositoryInterface;
use Illuminate\Http\Request;

class AbsenceController extends Controller
{
    public function __construct(
        private AbsenceRepositoryInterface $absenceRepository,
        private AbsenceService $absenceService,
        private PermissionService $permissionService
    ) {}

    public function index()
    {
        $absences = $this->absenceRepository->getAllWithRelations([
            'absentTeacher',
            'substituteTeacher',
            'classroom'
        ]);

        return view('teacher.absences.index', compact('absences'));
    }

    public function create()
    {
        $formData = $this->absenceService->getFormData();

        return view('teacher.absences.create', $formData);
    }

    public function store(StoreAbsenceRequest $request)
    {
        $this->absenceService->createAbsence($request->validated());

        return redirect()->route('guru.absences.index')
            ->with('success', 'Absensi berhasil ditambahkan.');
    }

    public function show(int $id)
    {
        $absence = $this->absenceRepository->findWithRelations($id, [
            'absentTeacher',
            'substituteTeacher',
            'classroom'
        ]);

        if (!$absence) {
            abort(404);
        }

        return view('teacher.absences.show', compact('absence'));
    }

    public function edit(int $id)
    {
        $absence = $this->absenceRepository->findWithRelations($id, [
            'absentTeacher',
            'substituteTeacher',
            'classroom'
        ]);

        if (!$absence) {
            abort(404);
        }

        $formData = $this->absenceService->getFormData();

        return view('teacher.absences.edit', array_merge(compact('absence'), $formData));
    }

    public function update(UpdateAbsenceRequest $request, int $id)
    {
        $absence = $this->absenceRepository->findWithRelations($id, []);

        if (!$absence) {
            abort(404);
        }

        $this->absenceService->updateAbsence($absence, $request->validated());

        return redirect()->route('guru.absences.index')
            ->with('success', 'Absensi berhasil diperbarui.');
    }

    public function destroy(Request $request)
    {
        if (!$this->permissionService->canDeleteAbsence($request->user())) {
            abort(403, 'Guru tidak diizinkan menghapus absensi.');
        }

        // If teacher has permission to delete, implement delete logic here
        return redirect()->route('guru.absences.index')
            ->with('error', 'Fitur tidak tersedia.');
    }
}
