<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;

$models = [
    'App\\Models\\Attendance',
    'App\\Models\\CashTransaction',
    'App\\Models\\Event',
    'App\\Models\\Jabatan',
    'App\\Models\\JenisKelamin',
    'App\\Models\\KategoriKas',
    'App\\Models\\Management',
    'App\\Models\\Member',
    'App\\Models\\Role',
    'App\\Models\\SubRanting',
    'App\\Models\\Tingkat',
    'App\\Models\\TipeKas',
    'App\\Models\\User',
];

echo "Checking model -> table mapping against current DB:\n";
$missing = [];
foreach ($models as $m) {
    if (!class_exists($m)) {
        echo "- Model {$m} does not exist.\n";
        continue;
    }
    $instance = new $m;
    $table = $instance->getTable();
    $exists = Schema::hasTable($table) ? 'YES' : 'NO';
    echo "- {$m} -> table='{$table}' exists={$exists}\n";
    if ($exists === 'NO') $missing[] = ["model"=>$m, "table"=>$table];
}

if (!empty($missing)) {
    echo "\nMissing tables detected:\n";
    foreach ($missing as $row) {
        echo "* {$row['model']} expects table '{$row['table']}'\n";
    }
} else {
    echo "\nAll checked model tables exist.\n";
}

return 0;
