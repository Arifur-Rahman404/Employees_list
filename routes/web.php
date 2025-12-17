<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;

Route::get('/', function () {
    return view('welcome');
});

// Employees list as home
Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
Route::get('/export-excel', [EmployeeController::class, 'exportExcel'])->name('export.excel');
