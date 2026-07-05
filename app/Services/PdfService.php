<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Student;

class PdfService
{
    public function generateProfilePdf(Student $student)
    {
        $pdf = Pdf::loadView('students.profile_pdf', compact('student'));
        return $pdf->download('student-' . $student->matric_number . '.pdf');
    }
}