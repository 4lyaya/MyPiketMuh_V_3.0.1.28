<?php

namespace App\Http\Requests\Classroom;

use App\Services\ClassroomService;

class UpdateClassroomRequest extends BaseClassroomRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'name' => 'required|string|max:255|unique:classrooms,name,' . $this->classroom->id,
        ]);
    }

    protected function getUniqueRule(): string
    {
        return 'unique:classrooms,name,' . $this->classroom->id;
    }
}
