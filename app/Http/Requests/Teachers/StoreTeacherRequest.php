<?php

namespace App\Http\Requests\Teachers;

class StoreTeacherRequest extends BaseTeacherRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'name' => 'required|string|max:255|unique:teachers,name',
            'phone' => 'nullable|string|max:20|unique:teachers,phone',
        ]);
    }

    protected function getUniqueRules(): array
    {
        return [
            'name' => 'unique:teachers,name',
            'phone' => 'unique:teachers,phone',
        ];
    }
}
