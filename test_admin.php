<?php
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = \Illuminate\Http\Request::capture()
);

// Test admin data
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

$admin = Admin::find(1);
if ($admin) {
    echo "Admin Found: " . $admin->email . "\n";
    echo "Is Active: " . ($admin->is_active ? "YES" : "NO") . "\n";
    echo "Password Correct: " . (Hash::check('password123', $admin->password) ? "YES" : "NO") . "\n";
} else {
    echo "Admin NOT FOUND\n";
}
