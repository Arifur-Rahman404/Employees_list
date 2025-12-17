<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$names = ['Airi Satou','Ashton Cox','Brielle Williamson'];
$rows = DB::table('employees')->whereIn('name', $names)->orderBy('name')->orderBy('id')->get();

$out = [];
foreach ($rows as $r) {
    $out[$r->name][] = ['id' => $r->id, 'position' => $r->position, 'office' => $r->office, 'age' => $r->age, 'start_date' => $r->start_date, 'salary' => $r->salary];
}

echo json_encode($out, JSON_PRETTY_PRINT)."\n";