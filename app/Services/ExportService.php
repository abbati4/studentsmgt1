<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Csv;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportService
{
    public function exportToExcel($students, $filename = 'students')
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $headers = [
            'Matric Number', 'Registration Number', 'Surname', 'First Name', 'Other Name',
            'Gender', 'Date of Birth', 'State of Origin', 'Local Government', 'Nationality',
            'Religion', 'Marital Status', 'Blood Group', 'Genotype',
            'Email', 'Phone', 'Residential Address', 'Parent/Guardian Name',
            'Parent/Guardian Phone', 'Parent/Guardian Email', 'Emergency Contact',
            'Programme', 'Faculty', 'Department', 'Admission Year', 'Entry Mode',
            'Level', 'Semester', 'Academic Session', 'Student Status'
        ];

        $sheet->fromArray([$headers], null, 'A1');

        $row = 2;
        foreach ($students as $student) {
            $sheet->fromArray([
                $student->matric_number,
                $student->registration_number,
                $student->surname,
                $student->first_name,
                $student->other_name,
                $student->gender,
                $student->date_of_birth,
                $student->state_of_origin,
                $student->local_government,
                $student->nationality,
                $student->religion,
                $student->marital_status,
                $student->blood_group,
                $student->genotype,
                $student->email,
                $student->phone,
                $student->residential_address,
                $student->parent_guardian_name,
                $student->parent_guardian_phone,
                $student->parent_guardian_email,
                $student->emergency_contact,
                $student->programme->name ?? '',
                $student->faculty->name ?? '',
                $student->department->name ?? '',
                $student->admission_year,
                $student->entry_mode,
                $student->level,
                $student->semester,
                $student->academic_session,
                $student->student_status,
            ], null, 'A' . $row);
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        return response()->stream(function() use ($writer) {
            $writer->save('php://output');
        }, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '.xlsx"',
        ]);
    }

    public function exportToCsv($students, $filename = 'students')
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $headers = [
            'Matric Number', 'Registration Number', 'Surname', 'First Name', 'Other Name',
            'Gender', 'Date of Birth', 'State of Origin', 'Local Government', 'Nationality',
            'Religion', 'Marital Status', 'Blood Group', 'Genotype',
            'Email', 'Phone', 'Residential Address', 'Parent/Guardian Name',
            'Parent/Guardian Phone', 'Parent/Guardian Email', 'Emergency Contact',
            'Programme', 'Faculty', 'Department', 'Admission Year', 'Entry Mode',
            'Level', 'Semester', 'Academic Session', 'Student Status'
        ];

        $sheet->fromArray([$headers], null, 'A1');

        $row = 2;
        foreach ($students as $student) {
            $sheet->fromArray([
                $student->matric_number,
                $student->registration_number,
                $student->surname,
                $student->first_name,
                $student->other_name,
                $student->gender,
                $student->date_of_birth,
                $student->state_of_origin,
                $student->local_government,
                $student->nationality,
                $student->religion,
                $student->marital_status,
                $student->blood_group,
                $student->genotype,
                $student->email,
                $student->phone,
                $student->residential_address,
                $student->parent_guardian_name,
                $student->parent_guardian_phone,
                $student->parent_guardian_email,
                $student->emergency_contact,
                $student->programme->name ?? '',
                $student->faculty->name ?? '',
                $student->department->name ?? '',
                $student->admission_year,
                $student->entry_mode,
                $student->level,
                $student->semester,
                $student->academic_session,
                $student->student_status,
            ], null, 'A' . $row);
            $row++;
        }

        $writer = new Csv($spreadsheet);
        return response()->stream(function() use ($writer) {
            $writer->save('php://output');
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '.csv"',
        ]);
    }
}