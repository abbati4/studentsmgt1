<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\Faculty;
use Illuminate\Database\Eloquent\Factories\Factory;

class DepartmentFactory extends Factory
{
    protected $model = Department::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->words(3, true),
            'code' => strtoupper($this->faker->unique()->lexify('???')),
            'faculty_id' => Faculty::factory(),
            'description' => $this->faker->sentence,
            'is_active' => $this->faker->boolean(80),
        ];
    }
}