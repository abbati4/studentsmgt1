<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProgrammeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $programmeId = $this->route('programme')?->id;

        return [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:programmes,code,' . $programmeId,
            'department_id' => 'required|exists:departments,id',
            'duration' => 'required|integer|min:1',
            'degree_type' => 'required|string|max:50',
            'is_active' => 'required|boolean',
        ];
    }
}