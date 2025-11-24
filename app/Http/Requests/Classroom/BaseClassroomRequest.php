<?php

namespace App\Http\Requests\Classroom;

use Illuminate\Foundation\Http\FormRequest;
use App\Services\ClassroomService;

abstract class BaseClassroomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama kelas wajib diisi',
            'name.string' => 'Nama kelas harus berupa teks',
            'name.max' => 'Nama kelas maksimal 255 karakter',
            'name.unique' => 'Nama kelas sudah digunakan',
        ];
    }

    abstract protected function getUniqueRule(): string;
}
