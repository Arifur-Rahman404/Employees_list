<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Employee;
use Spatie\SimpleExcel\SimpleExcelWriter;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::all();
        return view('employees.index', compact('employees'));
    }

    public function exportExcel()
    {
        $employees = Employee::all()->toArray();

        // create a temporary file in storage
        $fileName = 'employees_'.time().'.xlsx';
        $filePath = storage_path('app/'.$fileName);

        $writer = SimpleExcelWriter::create($filePath);
        $writer->addRows($employees);
        $writer->close();

        return response()->download($filePath, 'employees.xlsx')->deleteFileAfterSend(true);
    }
}
