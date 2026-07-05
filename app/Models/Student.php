<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'matric_number', 'registration_number', 'surname', 'first_name', 'other_name',
        'gender', 'date_of_birth', 'state_of_origin', 'local_government', 'nationality',
        'religion', 'marital_status', 'blood_group', 'genotype', 'passport',
        'email', 'phone', 'residential_address', 'parent_guardian_name',
        'parent_guardian_phone', 'parent_guardian_email', 'emergency_contact',
        'programme_id', 'faculty_id', 'department_id', 'admission_year',
        'entry_mode', 'level', 'semester', 'academic_session', 'student_status',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'admission_year' => 'integer',
    ];

    public function programme()
    {
        return $this->belongsTo(Programme::class);
    }

    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function getFullNameAttribute()
    {
        return trim($this->first_name . ' ' . $this->other_name . ' ' . $this->surname);
    }

    public function getPassportUrlAttribute()
    {
        return $this->passport ? asset('storage/' . $this->passport) : asset('images/default-avatar.png');
    }
}