<?php

namespace App\Exceptions;

use Exception;

class ClassroomNotFoundException extends Exception
{
    protected $message = 'Kelas tidak ditemukan.';

    public function render($request)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $this->getMessage()
            ], 404);
        }

        return redirect()->route('admin.classrooms.index')
            ->with('error', $this->getMessage());
    }
}
