<?php

namespace Tests\Feature;

use Database\Seeders\EmployeeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeSpecificUniqueTest extends TestCase
{
    use RefreshDatabase;

    public function test_specific_employees_appear_only_once()
    {
        $this->seed(EmployeeSeeder::class);

        $names = ['Airi Satou', 'Ashton Cox', 'Brielle Williamson'];

        foreach ($names as $name) {
            $count = \App\Models\Employee::where('name', $name)->count();
            $this->assertEquals(1, $count, "Employee '{$name}' should appear exactly once");
        }
    }
}
