<?php

namespace App\Exceptions;

use Exception;

class TeacherNotFoundException extends Exception
{
    protected $message = 'Guru tidak ditemukan.';

    public function render($request)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $this->getMessage()
            ], 404);
        }

        return redirect()->route('admin.teachers.index')
            ->with('error', $this->getMessage());
    }
}
