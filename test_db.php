<?php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$admins = \App\Models\Admin::all();
echo "Total admins: " . count($admins) . "\n";
foreach($admins as $admin) {
    echo "ID: " . $admin->id . ", Email: " . $admin->email . ", Active: " . $admin->is_active . "\n";
}
