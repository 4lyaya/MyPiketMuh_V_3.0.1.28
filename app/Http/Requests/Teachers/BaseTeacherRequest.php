<?php

namespace App\Http\Requests\Teachers;

use Illuminate\Foundation\Http\FormRequest;

abstract class BaseTeacherRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'status' => 'required|in:kepala sekolah,guru,karyawan',
            'alamat' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama guru wajib diisi',
            'name.string' => 'Nama guru harus berupa teks',
            'name.max' => 'Nama guru maksimal 255 karakter',
            'name.unique' => 'Nama guru sudah digunakan',
            'phone.string' => 'Nomor telepon harus berupa teks',
            'phone.max' => 'Nomor telepon maksimal 20 karakter',
            'phone.unique' => 'Nomor telepon sudah digunakan',
            'status.required' => 'Status wajib dipilih',
            'status.in' => 'Status tidak valid',
            'alamat.string' => 'Alamat harus berupa teks',
            'alamat.max' => 'Alamat maksimal 500 karakter',
        ];
    }

    abstract protected function getUniqueRules(): array;
}
