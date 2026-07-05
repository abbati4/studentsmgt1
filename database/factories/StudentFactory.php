<?php

namespace Database\Factories;

use App\Models\Student;
use App\Models\Programme;
use App\Models\Faculty;
use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    protected $model = Student::class;

    public function definition(): array
    {
        $gender = $this->faker->randomElement(['Male', 'Female']);
        $firstName = $this->faker->firstName($gender);
        $lastName = $this->faker->lastName;

        return [
            'matric_number' => 'MAT' . $this->faker->unique()->numberBetween(10000, 99999),
            'registration_number' => 'REG' . $this->faker->unique()->numberBetween(10000, 99999),
            'surname' => $lastName,
            'first_name' => $firstName,
            'other_name' => $this->faker->optional()->firstName,
            'gender' => $gender,
            'date_of_birth' => $this->faker->date('Y-m-d', '-18 years'),
            'state_of_origin' => $this->faker->state,
            'local_government' => $this->faker->city,
            'nationality' => 'Nigeria',
            'religion' => $this->faker->randomElement(['Christianity', 'Islam', 'Other']),
            'marital_status' => $this->faker->randomElement(['Single', 'Married', 'Divorced']),
            'blood_group' => $this->faker->randomElement(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-']),
            'genotype' => $this->faker->randomElement(['AA', 'AS', 'SS', 'AC']),
            'passport' => null,
            'email' => $this->faker->unique()->safeEmail,
            'phone' => $this->faker->phoneNumber,
            'residential_address' => $this->faker->address,
            'parent_guardian_name' => $this->faker->name,
            'parent_guardian_phone' => $this->faker->phoneNumber,
            'parent_guardian_email' => $this->faker->optional()->safeEmail,
            'emergency_contact' => $this->faker->phoneNumber,
            'programme_id' => Programme::factory(),
            'faculty_id' => Faculty::factory(),
            'department_id' => Department::factory(),
            'admission_year' => $this->faker->year,
            'entry_mode' => $this->faker->randomElement(['UTME', 'Direct Entry', 'Transfer']),
            'level' => $this->faker->randomElement(['100', '200', '300', '400']),
            'semester' => $this->faker->randomElement(['First', 'Second']),
            'academic_session' => $this->faker->year . '/' . ($this->faker->year + 1),
            'student_status' => $this->faker->randomElement(['Active', 'Inactive', 'Graduated']),
        ];
    }
}