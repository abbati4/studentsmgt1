<?php

namespace Database\Factories;

use App\Models\Programme;
use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProgrammeFactory extends Factory
{
    protected $model = Programme::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->words(2, true),
            'code' => strtoupper($this->faker->unique()->lexify('???')),
            'department_id' => Department::factory(),
            'duration' => $this->faker->numberBetween(3, 6),
            'degree_type' => $this->faker->randomElement(['B.Sc', 'B.A', 'M.Sc', 'Ph.D']),
            'is_active' => $this->faker->boolean(80),
        ];
    }
}