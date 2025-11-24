<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Teachers\StoreTeacherRequest;
use App\Http\Requests\Teachers\UpdateTeacherRequest;
use App\Services\TeacherService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TeacherController extends Controller
{
    public function __construct(
        private TeacherService $teacherService
    ) {}

    /**
     * Tampilkan semua guru (tanpa data yang di-soft delete)
     */
    public function index(): View
    {
        $data = $this->teacherService->getAllTeachers();
        return view('admin.teachers.index', $data);
    }

    /**
     * Form tambah guru
     */
    public function create(): View
    {
        $statusOptions = $this->teacherService->getTeacherStatusOptions();
        return view('admin.teachers.create', compact('statusOptions'));
    }

    /**
     * Simpan guru baru
     */
    public function store(StoreTeacherRequest $request): RedirectResponse
    {
        $this->teacherService->createTeacher($request->validated());

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Guru berhasil ditambahkan.');
    }

    /**
     * Detail guru
     */
    public function show(int $id): View
    {
        $data = $this->teacherService->getTeacherForView($id);

        if (!$data) {
            abort(404);
        }

        return view('admin.teachers.show', $data);
    }

    /**
     * Form edit guru
     */
    public function edit(int $id): View
    {
        $data = $this->teacherService->getTeacherForEdit($id);

        if (!$data) {
            abort(404);
        }

        $statusOptions = $this->teacherService->getTeacherStatusOptions();

        return view('admin.teachers.edit', array_merge($data, compact('statusOptions')));
    }

    /**
     * Update data guru
     */
    public function update(UpdateTeacherRequest $request, int $id): RedirectResponse
    {
        $success = $this->teacherService->updateTeacher($id, $request->validated());

        if (!$success) {
            abort(404);
        }

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Data guru berhasil diperbarui.');
    }

    /**
     * Soft delete guru
     */
    public function destroy(int $id): RedirectResponse
    {
        $success = $this->teacherService->softDeleteTeacher($id);

        if (!$success) {
            abort(404);
        }

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Guru berhasil dihapus.');
    }

    /**
     * Restore guru yang terhapus
     */
    public function restore(int $id): RedirectResponse
    {
        $success = $this->teacherService->restoreTeacher($id);

        if (!$success) {
            abort(404);
        }

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Guru berhasil dikembalikan.');
    }

    /**
     * Hapus permanen
     */
    public function deletePermanent(int $id): RedirectResponse
    {
        $success = $this->teacherService->forceDeleteTeacher($id);

        if (!$success) {
            abort(404);
        }

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Guru dihapus permanen.');
    }
}
