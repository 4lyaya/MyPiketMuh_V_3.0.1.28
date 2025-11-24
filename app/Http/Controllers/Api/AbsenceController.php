<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Absence;
use App\Models\Teacher;
use App\Models\Classroom;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AbsenceController extends Controller
{
    public function index(): JsonResponse
    {
        $absences = Absence::with(['absentTeacher', 'substituteTeacher', 'classroom'])->get();

        return response()->json([
            'success' => true,
            'data' => $absences
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'absent_teacher_id' => 'required|exists:teachers,id',
            'substitute_teacher_id' => 'nullable|exists:teachers,id',
            'classroom_id' => 'required|exists:classrooms,id',
            'replaced_at' => 'required|date',
            'periods_mask' => 'required|integer|min:0',
            'reason' => 'required|in:sakit,alpha,izin,terlambat,tugas_sekolah',
            'note' => 'nullable|string'
        ]);

        $absence = Absence::create($validated);
        $absence->load(['absentTeacher', 'substituteTeacher', 'classroom']);

        return response()->json([
            'success' => true,
            'message' => 'Absence created successfully',
            'data' => $absence
        ], 201);
    }

    public function show(Absence $absence): JsonResponse
    {
        $absence->load(['absentTeacher', 'substituteTeacher', 'classroom']);

        return response()->json([
            'success' => true,
            'data' => $absence
        ]);
    }

    public function update(Request $request, Absence $absence): JsonResponse
    {
        $validated = $request->validate([
            'absent_teacher_id' => 'sometimes|exists:teachers,id',
            'substitute_teacher_id' => 'nullable|exists:teachers,id',
            'classroom_id' => 'sometimes|exists:classrooms,id',
            'replaced_at' => 'sometimes|date',
            'periods_mask' => 'sometimes|integer|min:0',
            'reason' => 'sometimes|in:sakit,alpha,izin,terlambat,tugas_sekolah',
            'note' => 'nullable|string'
        ]);

        $absence->update($validated);
        $absence->load(['absentTeacher', 'substituteTeacher', 'classroom']);

        return response()->json([
            'success' => true,
            'message' => 'Absence updated successfully',
            'data' => $absence
        ]);
    }

    public function destroy(Absence $absence): JsonResponse
    {
        $absence->delete();

        return response()->json([
            'success' => true,
            'message' => 'Absence deleted successfully'
        ]);
    }

    // Custom method untuk mendapatkan absensi by teacher
    public function getByTeacher($teacherId): JsonResponse
    {
        $absences = Absence::with(['absentTeacher', 'substituteTeacher', 'classroom'])
            ->where('absent_teacher_id', $teacherId)
            ->orWhere('substitute_teacher_id', $teacherId)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $absences
        ]);
    }

    // Custom method untuk mendapatkan absensi by classroom
    public function getByClassroom($classroomId): JsonResponse
    {
        $absences = Absence::with(['absentTeacher', 'substituteTeacher', 'classroom'])
            ->where('classroom_id', $classroomId)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $absences
        ]);
    }
}
