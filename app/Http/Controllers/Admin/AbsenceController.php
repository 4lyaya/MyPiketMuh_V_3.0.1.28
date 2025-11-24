<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Absence\StoreAbsenceRequest;
use App\Http\Requests\Absence\UpdateAbsenceRequest;
use App\Services\AbsenceService;
use App\Services\PermissionService;
use App\Repositories\Contracts\AbsenceRepositoryInterface;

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

        return view('admin.absences.index', compact('absences'));
    }

    public function create()
    {
        $formData = $this->absenceService->getFormData();

        return view('admin.absences.create', $formData);
    }

    public function store(StoreAbsenceRequest $request)
    {
        $this->absenceService->createAbsence($request->validated());

        return redirect()->route('admin.absences.index')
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

        return view('admin.absences.show', compact('absence'));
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

        return view('admin.absences.edit', array_merge(compact('absence'), $formData));
    }

    public function update(UpdateAbsenceRequest $request, int $id)
    {
        $absence = $this->absenceRepository->findWithRelations($id, []);

        if (!$absence) {
            abort(404);
        }

        $this->absenceService->updateAbsence($absence, $request->validated());

        return redirect()->route('admin.absences.index')
            ->with('success', 'Absensi berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $absence = $this->absenceRepository->findWithRelations($id, []);

        if (!$absence) {
            abort(404);
        }

        $this->absenceService->deleteAbsence($absence);

        return redirect()->route('admin.absences.index')
            ->with('success', 'Absensi berhasil dihapus.');
    }
}
