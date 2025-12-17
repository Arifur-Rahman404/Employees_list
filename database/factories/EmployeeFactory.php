<?php

namespace Database\Factories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

class EmployeeFactory extends Factory
{
    protected $model = Employee::class;

    public function definition()
    {
        return [
            'name' => $this->faker->name,
            'position' => $this->faker->jobTitle,
            'office' => $this->faker->city,
            'age' => $this->faker->numberBetween(20, 70),
            'start_date' => $this->faker->date(),
            'salary' => '$'.$this->faker->numberBetween(20000, 200000),
        ];
    }
}
