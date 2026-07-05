<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            // Personal
            $table->string('matric_number')->unique();
            $table->string('registration_number')->unique();
            $table->string('surname');
            $table->string('first_name');
            $table->string('other_name')->nullable();
            $table->enum('gender', ['Male', 'Female', 'Other']);
            $table->date('date_of_birth');
            $table->string('state_of_origin');
            $table->string('local_government');
            $table->string('nationality');
            $table->string('religion')->nullable();
            $table->string('marital_status')->nullable();
            $table->string('blood_group')->nullable();
            $table->string('genotype')->nullable();
            $table->string('passport')->nullable(); // path

            // Contact
            $table->string('email')->unique();
            $table->string('phone');
            $table->text('residential_address');
            $table->string('parent_guardian_name');
            $table->string('parent_guardian_phone');
            $table->string('parent_guardian_email')->nullable();
            $table->string('emergency_contact');

            // Academic
            $table->foreignId('programme_id')->constrained()->onDelete('cascade');
            $table->foreignId('faculty_id')->constrained()->onDelete('cascade');
            $table->foreignId('department_id')->constrained()->onDelete('cascade');
            $table->year('admission_year');
            $table->string('entry_mode'); // UTME, Direct Entry, etc.
            $table->string('level'); // 100, 200, etc.
            $table->string('semester'); // First, Second
            $table->string('academic_session'); // e.g. 2024/2025
            $table->enum('student_status', ['Active', 'Inactive', 'Graduated', 'Suspended', 'Withdrawn'])->default('Active');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};