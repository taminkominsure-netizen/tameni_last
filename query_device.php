<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$fingerprint = '6cfe876166c03ec463cb06d384eb49a5';

$device = DB::table('user_devices')
    ->where('fingerprint', $fingerprint)
    ->whereNull('deleted_at')
    ->first();

if ($device) {
    echo "Device found:\n";
    echo json_encode($device, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
} else {
    echo "No device found with fingerprint: {$fingerprint}\n";
}
