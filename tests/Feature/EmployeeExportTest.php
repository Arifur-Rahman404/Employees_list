<?php

namespace Tests\Feature;

use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_employees_index_shows_names()
    {
        Employee::factory()->create(['name' => 'Alice']);

        $resp = $this->get('/employees');

        $resp->assertStatus(200);
        $resp->assertSee('Alice');
    }

    public function test_export_downloads_xlsx()
    {
        Employee::factory()->count(3)->create();

        $resp = $this->get('/export-excel');

        $resp->assertStatus(200);
        $resp->assertHeader('content-disposition');
        $this->assertStringContainsString('employees.xlsx', $resp->headers->get('content-disposition'));
    }
}
