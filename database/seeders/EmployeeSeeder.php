<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class EmployeeSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['name'=>'Airi Satou','position'=>'Accountant','office'=>'Tokyo','age'=>33,'start_date'=>'2008-11-28','salary'=>'$162,700'],
            ['name'=>'Ashton Cox','position'=>'Junior Technical Author','office'=>'San Francisco','age'=>66,'start_date'=>'2009-01-12','salary'=>'$86,000'],
            ['name'=>'Brielle Williamson','position'=>'Integration Specialist','office'=>'New York','age'=>61,'start_date'=>'2012-12-02','salary'=>'$372,000'],
            ['name'=>'Cedric Kelly','position'=>'Senior Javascript Developer','office'=>'Edinburgh','age'=>22,'start_date'=>'2012-03-29','salary'=>'$433,060'],
            ['name'=>'Garrett Winters','position'=>'Accountant','office'=>'Tokyo','age'=>63,'start_date'=>'2011-07-25','salary'=>'$170,750'],
            ['name'=>'Haley Kennedy','position'=>'Senior Marketing Designer','office'=>'London','age'=>43,'start_date'=>'2012-12-18','salary'=>'$313,500'],
            ['name'=>'Herrod Chandler','position'=>'Sales Assistant','office'=>'San Francisco','age'=>59,'start_date'=>'2012-08-06','salary'=>'$137,500'],
            ['name'=>'Jena Gaines','position'=>'Office Manager','office'=>'London','age'=>30,'start_date'=>'2008-12-19','salary'=>'$90,560'],
            ['name'=>'Quinn Flynn','position'=>'Support Lead','office'=>'Edinburgh','age'=>22,'start_date'=>'2013-03-03','salary'=>'$342,000'],
            ['name'=>'Charde Marshall','position'=>'Regional Director','office'=>'San Francisco','age'=>36,'start_date'=>'2008-10-16','salary'=>'$470,600'],
            ['name'=>'Colleen Hurst','position'=>'Javascript Developer','office'=>'San Francisco','age'=>39,'start_date'=>'2009-09-15','salary'=>'$205,500'],
            ['name'=>'Donna Snider','position'=>'Customer Support','office'=>'New York','age'=>27,'start_date'=>'2011-01-25','salary'=>'$112,000'],
            ['name'=>'Rhona Davidson','position'=>'Integration Specialist','office'=>'Tokyo','age'=>55,'start_date'=>'2010-10-14','salary'=>'$327,900'],
            ['name'=>'Shou Itou','position'=>'Regional Marketing','office'=>'Tokyo','age'=>20,'start_date'=>'2011-08-14','salary'=>'$163,000'],
        ];

        // Use upsert to avoid creating duplicate employee rows if seeder is run multiple times.
        // Use the combination of columns that uniquely identify an employee record.
        if (method_exists(\Illuminate\Database\Query\Builder::class, 'upsert')) {
            \Illuminate\Support\Facades\DB::table('employees')->upsert(
                $data,
                ['name', 'position', 'office', 'age', 'start_date', 'salary']
            );
        } else {
            // Fallback: attempt insert ignoring duplicates
            foreach ($data as $row) {
                try {
                    Employee::create($row);
                } catch (\Illuminate\Database\QueryException $e) {
                    // ignore duplicate entry errors
                }
            }
        }
    }
}
