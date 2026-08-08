<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$r1 = \App\Models\DailyRecord::find(1);
if ($r1) {
    $r1->delete();
}

$r2 = \App\Models\DailyRecord::find(2);
if ($r2) {
    $r2->work_date = '2026-08-08';
    $r2->save();
}

echo "Fixed";
