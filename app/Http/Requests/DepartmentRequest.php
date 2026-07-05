<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DepartmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $departmentId = $this->route('department')?->id;

        return [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:departments,code,' . $departmentId,
            'faculty_id' => 'required|exists:faculties,id',
            'description' => 'nullable|string',
            'is_active' => 'required|boolean',
        ];
    }
}