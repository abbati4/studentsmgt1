<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Programme;
use App\Models\Faculty;
use App\Models\Department;
use App\Http\Requests\StudentRequest;
use App\Services\ImportService;
use App\Services\ExportService;
use App\Services\PdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

class StudentController extends Controller
{
    protected $importService;
    protected $exportService;
    protected $pdfService;

    public function __construct(
        ImportService $importService,
        ExportService $exportService,
        PdfService $pdfService
    ) {
        $this->importService = $importService;
        $this->exportService = $exportService;
        $this->pdfService = $pdfService;
    }

    /**
     * Display a listing of students with server-side DataTables.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Student::with(['faculty', 'department', 'programme']);

            // Apply filters
            if ($request->filled('faculty_id')) {
                $query->where('faculty_id', $request->faculty_id);
            }
            if ($request->filled('department_id')) {
                $query->where('department_id', $request->department_id);
            }
            if ($request->filled('programme_id')) {
                $query->where('programme_id', $request->programme_id);
            }
            if ($request->filled('level')) {
                $query->where('level', $request->level);
            }
            if ($request->filled('gender')) {
                $query->where('gender', $request->gender);
            }
            if ($request->filled('student_status')) {
                $query->where('student_status', $request->student_status);
            }

            // Search (global)
            if ($request->filled('search') && $request->search['value']) {
                $search = $request->search['value'];
                $query->where(function ($q) use ($search) {
                    $q->where('matric_number', 'LIKE', "%{$search}%")
                      ->orWhere('registration_number', 'LIKE', "%{$search}%")
                      ->orWhere('surname', 'LIKE', "%{$search}%")
                      ->orWhere('first_name', 'LIKE', "%{$search}%")
                      ->orWhere('other_name', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%")
                      ->orWhere('phone', 'LIKE', "%{$search}%");
                });
            }

            // Order
            $orderColumn = $request->order[0]['column'] ?? 2;
            $orderDir = $request->order[0]['dir'] ?? 'asc';
            $columns = ['id', 'matric_number', 'registration_number', 'surname', 'first_name', 'other_name', 'gender', 'date_of_birth', 'state_of_origin', 'local_government', 'nationality', 'religion', 'marital_status', 'blood_group', 'genotype', 'passport', 'email', 'phone', 'residential_address', 'parent_guardian_name', 'parent_guardian_phone', 'parent_guardian_email', 'emergency_contact', 'programme_id', 'faculty_id', 'department_id', 'admission_year', 'entry_mode', 'level', 'semester', 'academic_session', 'student_status', 'created_at', 'updated_at'];
            $orderColumnName = $columns[$orderColumn] ?? 'matric_number';
            $query->orderBy($orderColumnName, $orderDir);

            $students = $query->paginate($request->length ?? 10);

            return response()->json([
                'draw' => intval($request->draw),
                'recordsTotal' => Student::count(),
                'recordsFiltered' => $query->count(),
                'data' => $students->map(function ($student) {
                    return [
                        'checkbox' => '<input type="checkbox" class="student-checkbox" value="' . $student->id . '">',
                        'passport' => '<img src="' . $student->passport_url . '" class="passport-thumb" alt="Passport">',
                        'matric_number' => $student->matric_number,
                        'full_name' => $student->full_name,
                        'faculty_name' => $student->faculty->name ?? '',
                        'department_name' => $student->department->name ?? '',
                        'programme_name' => $student->programme->name ?? '',
                        'level' => $student->level,
                        'gender' => $student->gender,
                        'student_status' => '<span class="badge bg-' . ($student->student_status == 'Active' ? 'success' : 'warning') . '">' . $student->student_status . '</span>',
                        'actions' =>
                            '<a href="' . route('students.show', $student) . '" class="btn btn-sm btn-info"><i class="bi bi-eye"></i></a> ' .
                            '<a href="' . route('students.edit', $student) . '" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i></a> ' .
                            '<form action="' . route('students.destroy', $student) . '" method="POST" style="display:inline-block;">' .
                            csrf_field() . method_field('DELETE') .
                            '<button type="submit" class="btn btn-sm btn-danger" onclick="return confirm(\'Delete this student?\')"><i class="bi bi-trash"></i></button>' .
                            '</form>',
                    ];
                }),
            ]);
        }

        // For initial page load: get faculties for filter dropdown
        $faculties = Faculty::where('is_active', true)->get();
        return view('students.index', compact('faculties'));
    }

    /**
     * Show the form for creating a new student.
     */
    public function create()
    {
        $programmes = Programme::with('department.faculty')->where('is_active', true)->get();
        return view('students.create', compact('programmes'));
    }

    /**
     * Store a newly created student in storage.
     */
    public function store(StudentRequest $request)
    {
        $data = $request->validated();

        // Handle passport upload
        if ($request->hasFile('passport')) {
            $path = $request->file('passport')->store('passports', 'public');
            $data['passport'] = $path;
        }

        // Auto-set faculty and department (already done in request prepareForValidation, but double-check)
        if (!isset($data['faculty_id']) && isset($data['programme_id'])) {
            $programme = Programme::with('department.faculty')->find($data['programme_id']);
            if ($programme) {
                $data['faculty_id'] = $programme->department->faculty_id;
                $data['department_id'] = $programme->department_id;
            }
        }

        Student::create($data);

        return redirect()->route('students.index')->with('success', 'Student registered successfully.');
    }

    /**
     * Display the specified student profile.
     */
    public function show(Student $student)
    {
        $student->load(['programme', 'faculty', 'department']);
        return view('students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified student.
     */
    public function edit(Student $student)
    {
        $programmes = Programme::with('department.faculty')->where('is_active', true)->get();
        return view('students.edit', compact('student', 'programmes'));
    }

    /**
     * Update the specified student in storage.
     */
    public function update(StudentRequest $request, Student $student)
    {
        $data = $request->validated();

        // Handle passport upload
        if ($request->hasFile('passport')) {
            // Delete old passport if exists
            if ($student->passport && Storage::disk('public')->exists($student->passport)) {
                Storage::disk('public')->delete($student->passport);
            }
            $path = $request->file('passport')->store('passports', 'public');
            $data['passport'] = $path;
        }

        // Auto-set faculty and department
        if (!isset($data['faculty_id']) && isset($data['programme_id'])) {
            $programme = Programme::with('department.faculty')->find($data['programme_id']);
            if ($programme) {
                $data['faculty_id'] = $programme->department->faculty_id;
                $data['department_id'] = $programme->department_id;
            }
        }

        $student->update($data);

        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }

    /**
     * Remove the specified student from storage.
     */
    public function destroy(Student $student)
    {
        if ($student->passport && Storage::disk('public')->exists($student->passport)) {
            Storage::disk('public')->delete($student->passport);
        }
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }

    /**
     * AJAX search for students (instant search).
     */
    public function search(Request $request)
    {
        $search = $request->get('q');
        $students = Student::with(['faculty', 'department', 'programme'])
            ->where('matric_number', 'LIKE', "%{$search}%")
            ->orWhere('registration_number', 'LIKE', "%{$search}%")
            ->orWhere('surname', 'LIKE', "%{$search}%")
            ->orWhere('first_name', 'LIKE', "%{$search}%")
            ->orWhere('email', 'LIKE', "%{$search}%")
            ->orWhere('phone', 'LIKE', "%{$search}%")
            ->limit(10)
            ->get();

        return response()->json($students->map(function ($student) {
            return [
                'id' => $student->id,
                'matric_number' => $student->matric_number,
                'full_name' => $student->full_name,
                'programme' => $student->programme->name ?? '',
                'passport' => $student->passport_url,
            ];
        }));
    }

    /**
     * Export students to Excel, CSV, or PDF.
     */
    public function export(Request $request)
    {
        $format = $request->get('format', 'excel');
        $ids = $request->get('ids', []);
        $query = Student::with(['faculty', 'department', 'programme']);

        // Apply filters if present
        if ($request->filled('faculty_id')) {
            $query->where('faculty_id', $request->faculty_id);
        }
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }
        if ($request->filled('programme_id')) {
            $query->where('programme_id', $request->programme_id);
        }
        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }
        if ($request->filled('student_status')) {
            $query->where('student_status', $request->student_status);
        }

        if (!empty($ids)) {
            $query->whereIn('id', $ids);
        }

        $students = $query->get();

        if ($students->isEmpty()) {
            return redirect()->back()->with('error', 'No students to export.');
        }

        $filename = 'students_' . now()->format('Ymd_His');

        if ($format === 'excel') {
            return $this->exportService->exportToExcel($students, $filename);
        } elseif ($format === 'csv') {
            return $this->exportService->exportToCsv($students, $filename);
        } elseif ($format === 'pdf') {
            // For PDF, we'll generate a PDF listing all students (summary)
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('students.export_pdf', compact('students'));
            return $pdf->download($filename . '.pdf');
        }

        return redirect()->back()->with('error', 'Invalid export format.');
    }

    /**
     * Import preview: upload file, parse, show preview.
     */
    public function importPreview(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:5120',
        ]);

        $file = $request->file('file');
        $result = $this->importService->parseFile($file);

        if (!empty($result['errors'])) {
            // Store errors in session for display
            session()->flash('import_errors', $result['errors']);
        }

        // Store valid data in session for later confirmation
        Session::put('import_data', $result['data']);

        return response()->json([
            'data' => $result['data'],
            'errors' => $result['errors'],
        ]);
    }

    /**
     * Confirm and store imported students.
     */
    public function importStore(Request $request)
    {
        $data = $request->input('data');
        if (is_string($data)) {
            $data = json_decode($data, true);
        }

        if (empty($data)) {
            $data = Session::get('import_data', []);
        }

        if (empty($data)) {
            return redirect()->route('students.index')->with('error', 'No data to import.');
        }

        $count = 0;
        $errors = [];

        DB::beginTransaction();
        try {
            foreach ($data as $row) {
                // Remove any extra fields not in fillable
                $row = array_intersect_key($row, array_flip((new Student())->getFillable()));
                Student::create($row);
                $count++;
            }
            DB::commit();
            Session::forget('import_data');
            return redirect()->route('students.index')->with('success', "Successfully imported {$count} students.");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('students.index')->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    /**
     * Download Excel template for import.
     */
    public function downloadTemplate()
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $headers = [
            'matric_number', 'registration_number', 'surname', 'first_name', 'other_name',
            'gender', 'date_of_birth', 'state_of_origin', 'local_government', 'nationality',
            'religion', 'marital_status', 'blood_group', 'genotype',
            'email', 'phone', 'residential_address', 'parent_guardian_name',
            'parent_guardian_phone', 'parent_guardian_email', 'emergency_contact',
            'programme_code', 'admission_year', 'entry_mode', 'level', 'semester',
            'academic_session', 'student_status'
        ];

        $sheet->fromArray([$headers], null, 'A1');

        // Add sample data (optional)
        $sample = [
            'MAT001', 'REG001', 'Doe', 'John', 'Michael',
            'Male', '2000-01-01', 'Lagos', 'Ikeja', 'Nigeria',
            'Christian', 'Single', 'O+', 'AA',
            'john.doe@example.com', '08012345678', '123 Main St', 'Jane Doe',
            '08087654321', 'jane@example.com', '0801112222',
            'CSC101', '2024', 'UTME', '100', 'First',
            '2024/2025', 'Active'
        ];
        $sheet->fromArray([$sample], null, 'A2');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        return response()->stream(function() use ($writer) {
            $writer->save('php://output');
        }, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="import_template.xlsx"',
        ]);
    }

    /**
     * Generate and download PDF profile for a single student.
     */
    public function printProfile(Student $student)
    {
        $student->load(['programme', 'faculty', 'department']);
        return $this->pdfService->generateProfilePdf($student);
    }

    /**
     * Bulk delete students.
     */
    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids', []);
        if (empty($ids)) {
            return response()->json(['success' => false, 'message' => 'No students selected.']);
        }

        $students = Student::whereIn('id', $ids)->get();
        foreach ($students as $student) {
            if ($student->passport && Storage::disk('public')->exists($student->passport)) {
                Storage::disk('public')->delete($student->passport);
            }
        }

        Student::whereIn('id', $ids)->delete();

        return response()->json(['success' => true, 'message' => 'Students deleted successfully.']);
    }
}