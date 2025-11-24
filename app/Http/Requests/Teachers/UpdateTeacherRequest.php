<?php

namespace App\Http\Requests\Teachers;

class UpdateTeacherRequest extends BaseTeacherRequest
{
    public function rules(): array
    {
        $id = $this->teacher->id;

        return array_merge(parent::rules(), [
            'name' => 'required|string|max:255|unique:teachers,name,' . $id,
            'phone' => 'nullable|string|max:20|unique:teachers,phone,' . $id,
        ]);
    }

    protected function getUniqueRules(): array
    {
        $id = $this->teacher->id;

        return [
            'name' => 'unique:teachers,name,' . $id,
            'phone' => 'unique:teachers,phone,' . $id,
        ];
    }
}
