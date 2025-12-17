<?php

namespace Tests\Feature;

use Database\Seeders\EmployeeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeNoDuplicateTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeding_twice_does_not_create_duplicates()
    {
        // Run seeder once
        $this->seed(EmployeeSeeder::class);

        $countOnce = \App\Models\Employee::count();

        // Run seeder second time
        $this->seed(EmployeeSeeder::class);

        $countTwice = \App\Models\Employee::count();

        $this->assertEquals($countOnce, $countTwice, 'Seeding twice should not increase unique employee count');
    }
}
