<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // first, remove any exact duplicate rows so adding a unique index succeeds
        $columns = ['name', 'position', 'office', 'age', 'start_date', 'salary'];

        $duplicates = \Illuminate\Support\Facades\DB::table('employees')
            ->select($columns)
            ->selectRaw('COUNT(*) as cnt')
            ->groupBy($columns)
            ->havingRaw('cnt > 1')
            ->get();

        foreach ($duplicates as $dup) {
            $query = \Illuminate\Support\Facades\DB::table('employees');

            foreach ($columns as $col) {
                $query->where($col, $dup->{$col});
            }

            // keep the first (lowest id) and delete the rest
            $keepId = (clone $query)->min('id');

            (clone $query)->where('id', '!=', $keepId)->delete();
        }

        Schema::table('employees', function (Blueprint $table) use ($columns) {
            // composite unique index across columns that define an employee record
            $table->unique($columns, 'employees_unique_record');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropUnique('employees_unique_record');
        });
    }
};
