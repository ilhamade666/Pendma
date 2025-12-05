<?php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

$email = 'admin@pendma.id';
$password = 'password123';

echo "=== Testing Admin Login ===\n";
echo "Email: $email\n";
echo "Password: $password\n\n";

// 1. Check if admin exists
$admin = Admin::where('email', $email)->first();
if (!$admin) {
    echo "[FAIL] Admin not found\n";
    exit(1);
}
echo "[OK] Admin found: ID=" . $admin->id . "\n";

// 2. Check password
if (!Hash::check($password, $admin->password)) {
    echo "[FAIL] Password mismatch\n";
    echo "Stored hash: " . $admin->password . "\n";
    exit(1);
}
echo "[OK] Password verified\n";

// 3. Check if active
if (!$admin->is_active) {
    echo "[FAIL] Admin not active\n";
    exit(1);
}
echo "[OK] Admin is active\n";

// 4. Try to login
Auth::guard('admin')->login($admin);
if (Auth::guard('admin')->check()) {
    echo "[OK] Login successful via Auth::guard('admin')\n";
    echo "Current user: " . Auth::guard('admin')->user()->email . "\n";
} else {
    echo "[FAIL] Auth::guard('admin')->check() returned false after login\n";
}

// 5. Update last_login
$admin->update(['last_login' => now()]);
echo "[OK] Updated last_login\n";

echo "\n=== Test Complete ===\n";
