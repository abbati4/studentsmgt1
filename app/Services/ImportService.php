<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;

class ImportService
{
    public function parseFile($file): array
    {
        $spreadsheet = IOFactory::load($file->getRealPath());
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();

        if (empty($rows)) {
            return ['data' => [], 'errors' => ['The file is empty.']];
        }

        $headers = array_shift($rows);
        $expectedHeaders = [
            'matric_number', 'registration_number', 'surname', 'first_name', 'other_name',
            'gender', 'date_of_birth', 'state_of_origin', 'local_government', 'nationality',
            'religion', 'marital_status', 'blood_group', 'genotype',
            'email', 'phone', 'residential_address', 'parent_guardian_name',
            'parent_guardian_phone', 'parent_guardian_email', 'emergency_contact',
            'programme_code', 'admission_year', 'entry_mode', 'level', 'semester',
            'academic_session', 'student_status'
        ];

        // Validate headers
        $headerDiff = array_diff($expectedHeaders, $headers);
        if (!empty($headerDiff)) {
            return ['data' => [], 'errors' => ['Invalid column headers. Expected: ' . implode(', ', $expectedHeaders)]];
        }

        $validData = [];
        $errors = [];

        foreach ($rows as $rowIndex => $row) {
            $rowData = array_combine($headers, $row);

            // Find programme by code (assuming programme_code column)
            $programme = \App\Models\Programme::where('code', $rowData['programme_code'])->first();
            if (!$programme) {
                $errors[] = "Row " . ($rowIndex + 2) . ": Programme code '{$rowData['programme_code']}' not found.";
                continue;
            }

            // Merge programme's faculty and department
            $rowData['programme_id'] = $programme->id;
            $rowData['faculty_id'] = $programme->department->faculty_id;
            $rowData['department_id'] = $programme->department_id;

            unset($rowData['programme_code']);

            // Validate row
            $validator = Validator::make($rowData, [
                'matric_number' => 'required|unique:students,matric_number',
                'registration_number' => 'required|unique:students,registration_number',
                'surname' => 'required|string|max:100',
                'first_name' => 'required|string|max:100',
                'gender' => 'required|in:Male,Female,Other',
                'date_of_birth' => 'required|date|before:today',
                'state_of_origin' => 'required|string|max:100',
                'local_government' => 'required|string|max:100',
                'nationality' => 'required|string|max:100',
                'email' => 'required|email|unique:students,email',
                'phone' => 'required|string|max:20',
                'residential_address' => 'required|string',
                'parent_guardian_name' => 'required|string|max:255',
                'parent_guardian_phone' => 'required|string|max:20',
                'emergency_contact' => 'required|string|max:20',
                'programme_id' => 'required|exists:programmes,id',
                'admission_year' => 'required|integer|min:2000|max:' . date('Y'),
                'entry_mode' => 'required|string|max:50',
                'level' => 'required|string|max:10',
                'semester' => 'required|string|max:20',
                'academic_session' => 'required|string|max:20',
                'student_status' => 'required|in:Active,Inactive,Graduated,Suspended,Withdrawn',
            ]);

            if ($validator->fails()) {
                $errors[] = "Row " . ($rowIndex + 2) . ": " . implode(', ', $validator->errors()->all());
            } else {
                $validData[] = $rowData;
            }
        }

        return [
            'data' => $validData,
            'errors' => $errors,
        ];
    }
}