<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'position',
        'office',
        'age',
        'start_date',
        'salary',
    ];

    protected $casts = [
        'start_date' => 'date',
        'age' => 'integer',
    ];
}
