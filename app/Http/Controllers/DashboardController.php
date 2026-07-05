<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use App\Models\Department;
use App\Models\Programme;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalFaculties = Faculty::count();
        $totalDepartments = Department::count();
        $totalProgrammes = Programme::count();
        $totalStudents = Student::count();
        $activeStudents = Student::where('student_status', 'Active')->count();
        $maleStudents = Student::where('gender', 'Male')->count();
        $femaleStudents = Student::where('gender', 'Female')->count();
        $recentStudents = Student::with(['programme', 'faculty', 'department'])
                                ->latest()
                                ->limit(10)
                                ->get();

        // Chart data
        $studentsPerFaculty = Faculty::withCount('students')->get()->pluck('students_count', 'name');
        $studentsPerDepartment = Department::withCount('students')->get()->pluck('students_count', 'name');
        $studentsPerProgramme = Programme::withCount('students')->get()->pluck('students_count', 'name');
        $genderDistribution = Student::select('gender', DB::raw('count(*) as total'))
                                      ->groupBy('gender')
                                      ->pluck('total', 'gender');
        $admissionTrend = Student::select('admission_year', DB::raw('count(*) as total'))
                                  ->groupBy('admission_year')
                                  ->orderBy('admission_year')
                                  ->pluck('total', 'admission_year');

        return view('dashboard.index', compact(
            'totalFaculties', 'totalDepartments', 'totalProgrammes', 'totalStudents',
            'activeStudents', 'maleStudents', 'femaleStudents', 'recentStudents',
            'studentsPerFaculty', 'studentsPerDepartment', 'studentsPerProgramme',
            'genderDistribution', 'admissionTrend'
        ));
    }
}