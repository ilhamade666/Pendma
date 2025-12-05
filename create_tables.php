<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

echo "=== Membuat Tabel Database ===\n";

try {
    // Run migrations
    $kernel->call('migrate:refresh', ['--seed' => true]);
    echo "\n✓ Migration berhasil dijalankan!\n";
} catch (\Exception $e) {
    echo "\n✗ Error: " . $e->getMessage() . "\n";
}
?>
