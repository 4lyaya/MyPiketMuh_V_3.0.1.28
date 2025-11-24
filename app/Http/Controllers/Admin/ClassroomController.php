<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Classroom\StoreClassroomRequest;
use App\Http\Requests\Classroom\UpdateClassroomRequest;
use App\Services\ClassroomService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ClassroomController extends Controller
{
    public function __construct(
        private ClassroomService $classroomService
    ) {}

    public function index(): View
    {
        $data = $this->classroomService->getAllClassrooms();
        return view('admin.classrooms.index', $data);
    }

    public function create(): View
    {
        return view('admin.classrooms.create');
    }

    public function store(StoreClassroomRequest $request): RedirectResponse
    {
        $this->classroomService->createClassroom($request->validated());
        return redirect()->route('admin.classrooms.index')
            ->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function show(int $id): View
    {
        $data = $this->classroomService->getClassroomForView($id);
        if (!$data) abort(404);
        return view('admin.classrooms.show', $data);
    }

    public function edit(int $id): View
    {
        $data = $this->classroomService->getClassroomForEdit($id);
        if (!$data) abort(404);
        return view('admin.classrooms.edit', $data);
    }

    public function update(UpdateClassroomRequest $request, int $id): RedirectResponse
    {
        $success = $this->classroomService->updateClassroom($id, $request->validated());
        if (!$success) abort(404);
        return redirect()->route('admin.classrooms.index')
            ->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $success = $this->classroomService->deleteClassroom($id);
        if (!$success) abort(404);
        return redirect()->route('admin.classrooms.index')
            ->with('success', 'Kelas berhasil dihapus.');
    }
}
