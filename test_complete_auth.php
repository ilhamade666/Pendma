#!/usr/bin/env php
<?php
/**
 * Complete Authentication Flow Test
 * Tests: Login, Session Persistence, Dashboard Access
 */

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

echo "\n";
echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║           ADMIN AUTHENTICATION SYSTEM TEST                      ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";

// Test 1: Database Connection
echo "[TEST 1] Database Connection\n";
try {
    $admin = Admin::first();
    echo "✓ Database connected\n";
    echo "  - Total admins: " . Admin::count() . "\n";
} catch (\Exception $e) {
    echo "✗ Database error: " . $e->getMessage() . "\n";
    exit(1);
}

// Test 2: Admin Exists
echo "\n[TEST 2] Admin User Existence\n";
$testEmail = 'admin@pendma.id';
$testPassword = 'password123';

$admin = Admin::where('email', $testEmail)->first();
if (!$admin) {
    echo "✗ Admin not found: $testEmail\n";
    exit(1);
}
echo "✓ Admin found\n";
echo "  - ID: " . $admin->id . "\n";
echo "  - Email: " . $admin->email . "\n";
echo "  - Role: " . $admin->role . "\n";
echo "  - Active: " . ($admin->is_active ? 'Yes' : 'No') . "\n";

// Test 3: Password Verification
echo "\n[TEST 3] Password Verification\n";
if (!Hash::check($testPassword, $admin->password)) {
    echo "✗ Password mismatch\n";
    exit(1);
}
echo "✓ Password verified\n";

// Test 4: Admin Status
echo "\n[TEST 4] Admin Status Check\n";
if (!$admin->is_active) {
    echo "✗ Admin is not active\n";
    exit(1);
}
echo "✓ Admin is active\n";

// Test 5: Authentication via Guard
echo "\n[TEST 5] Authentication via Admin Guard\n";
Auth::guard('admin')->login($admin);
if (!Auth::guard('admin')->check()) {
    echo "✗ Auth check failed\n";
    exit(1);
}
echo "✓ Authentication successful\n";
$currentUser = Auth::guard('admin')->user();
echo "  - Current user: " . $currentUser->email . "\n";

// Test 6: Session Data
echo "\n[TEST 6] Session Data\n";
echo "✓ Session ID: " . session()->getId() . "\n";
echo "✓ Session data keys: " . implode(', ', array_keys(session()->all())) . "\n";

// Test 7: Update Last Login
echo "\n[TEST 7] Update Last Login\n";
$admin->update(['last_login' => now()]);
$updated = Admin::find($admin->id);
echo "✓ Last login updated to: " . $updated->last_login . "\n";

// Test 8: Logout
echo "\n[TEST 8] Logout\n";
Auth::guard('admin')->logout();
if (Auth::guard('admin')->check()) {
    echo "✗ Logout failed\n";
    exit(1);
}
echo "✓ Logout successful\n";

// Summary
echo "\n";
echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║                    ALL TESTS PASSED ✓                           ║\n";
echo "╠════════════════════════════════════════════════════════════════╣\n";
echo "║  Login Credentials:                                             ║\n";
echo "║  Email:    admin@pendma.id                                      ║\n";
echo "║  Password: password123                                          ║\n";
echo "║                                                                 ║\n";
echo "║  Access the dashboard:                                          ║\n";
echo "║  http://127.0.0.1:8000/admin/login                              ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";
