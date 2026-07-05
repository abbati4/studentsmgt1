<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $studentId = $this->route('student')?->id;

        return [
            'matric_number' => 'required|string|max:20|unique:students,matric_number,' . $studentId,
            'registration_number' => 'required|string|max:20|unique:students,registration_number,' . $studentId,
            'surname' => 'required|string|max:100',
            'first_name' => 'required|string|max:100',
            'other_name' => 'nullable|string|max:100',
            'gender' => 'required|in:Male,Female,Other',
            'date_of_birth' => 'required|date|before:today',
            'state_of_origin' => 'required|string|max:100',
            'local_government' => 'required|string|max:100',
            'nationality' => 'required|string|max:100',
            'religion' => 'nullable|string|max:50',
            'marital_status' => 'nullable|string|max:50',
            'blood_group' => 'nullable|string|max:10',
            'genotype' => 'nullable|string|max:10',
            'passport' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'email' => 'required|email|unique:students,email,' . $studentId,
            'phone' => 'required|string|max:20',
            'residential_address' => 'required|string',
            'parent_guardian_name' => 'required|string|max:255',
            'parent_guardian_phone' => 'required|string|max:20',
            'parent_guardian_email' => 'nullable|email|max:255',
            'emergency_contact' => 'required|string|max:20',
            'programme_id' => 'required|exists:programmes,id',
            'admission_year' => 'required|integer|min:2000|max:' . date('Y'),
            'entry_mode' => 'required|string|max:50',
            'level' => 'required|string|max:10',
            'semester' => 'required|string|max:20',
            'academic_session' => 'required|string|max:20',
            'student_status' => 'required|in:Active,Inactive,Graduated,Suspended,Withdrawn',
        ];
    }

    public function messages(): array
    {
        return [
            'matric_number.unique' => 'The matric number has already been taken.',
            'registration_number.unique' => 'The registration number has already been taken.',
            'email.unique' => 'The email address is already registered.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Auto-set faculty and department from programme
        if ($this->filled('programme_id')) {
            $programme = \App\Models\Programme::with('department.faculty')->find($this->programme_id);
            if ($programme) {
                $this->merge([
                    'faculty_id' => $programme->department->faculty_id,
                    'department_id' => $programme->department_id,
                ]);
            }
        }
    }
}