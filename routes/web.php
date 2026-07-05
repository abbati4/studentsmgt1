<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ProgrammeController;
use App\Http\Controllers\StudentController;

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);
    Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [RegisterController::class, 'register']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Resource routes with extra actions
    Route::resource('faculties', FacultyController::class);
    Route::get('faculties/search', [FacultyController::class, 'search'])->name('faculties.search');

    Route::resource('departments', DepartmentController::class);
    Route::get('departments/search', [DepartmentController::class, 'search'])->name('departments.search');

    Route::resource('programmes', ProgrammeController::class);
    Route::get('programmes/search', [ProgrammeController::class, 'search'])->name('programmes.search');

    Route::get('students/export', [StudentController::class, 'export'])->name('students.export');
    Route::post('students/import', [StudentController::class, 'import'])->name('students.import');
    Route::post('students/import-preview', [StudentController::class, 'importPreview'])->name('students.import.preview');
    Route::post('students/import-store', [StudentController::class, 'importStore'])->name('students.import.store');
    Route::get('students/download-template', [StudentController::class, 'downloadTemplate'])->name('students.template');
    Route::get('students/{student}/print', [StudentController::class, 'printProfile'])->name('students.print');
    Route::delete('students/bulk-delete', [StudentController::class, 'bulkDelete'])->name('students.bulk-delete');
    Route::resource('students', StudentController::class);

    // API endpoints for AJAX
    Route::get('api/departments-by-faculty/{faculty}', function ($facultyId) {
        return \App\Models\Department::where('faculty_id', $facultyId)->where('is_active', true)->get(['id', 'name']);
    });
    Route::get('api/programmes-by-department/{department}', function ($deptId) {
        return \App\Models\Programme::where('department_id', $deptId)->where('is_active', true)->get(['id', 'name']);
    });
    Route::get('api/programme-details/{programme}', function ($programmeId) {
        $programme = \App\Models\Programme::with('department.faculty')->findOrFail($programmeId);
        return response()->json([
            'faculty' => $programme->department->faculty,
            'department' => $programme->department,
        ]);
    });
});