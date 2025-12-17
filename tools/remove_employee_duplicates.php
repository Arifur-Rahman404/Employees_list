<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$names = ['Airi Satou','Ashton Cox','Brielle Williamson'];

foreach ($names as $name) {
    $rows = DB::table('employees')->where('name', $name)->orderBy('id')->get();
    if ($rows->count() <= 1) {
        echo "{$name}: no duplicates\n";
        continue;
    }

    // prefer a row with numeric salary (no $) or lowest id
    $keep = null;
    foreach ($rows as $r) {
        if (!str_starts_with($r->salary, '$')) {
            $keep = $r;
            break;
        }
    }

    if (is_null($keep)) {
        $keep = $rows->first();
    }

    echo "{$name}: keeping id {$keep->id}\n";

    foreach ($rows as $r) {
        if ($r->id == $keep->id) continue;
        echo "Deleting id {$r->id} (salary: {$r->salary})\n";
        DB::table('employees')->where('id', $r->id)->delete();
    }
}

echo "Done.\n";