<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ClassroomController extends Controller
{
    public function index(): JsonResponse
    {
        $classrooms = Classroom::all();
        return response()->json([
            'success' => true,
            'data' => $classrooms
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $classroom = Classroom::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Classroom created successfully',
            'data' => $classroom
        ], 201);
    }

    public function show(Classroom $classroom): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $classroom
        ]);
    }

    public function update(Request $request, Classroom $classroom): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $classroom->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Classroom updated successfully',
            'data' => $classroom
        ]);
    }

    public function destroy(Classroom $classroom): JsonResponse
    {
        $classroom->delete();

        return response()->json([
            'success' => true,
            'message' => 'Classroom deleted successfully'
        ]);
    }
}
