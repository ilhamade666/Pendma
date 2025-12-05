<?php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Simulate a request to /admin/dashboard
$request = \Illuminate\Http\Request::create('/admin/dashboard', 'GET');
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);

// First test: without authentication
echo "Test 1: Access dashboard WITHOUT authentication\n";
echo "Expected: Redirect to login\n";
try {
    $response = $kernel->handle($request);
    echo "Status: " . $response->getStatusCode() . "\n";
    if ($response->getStatusCode() === 302) {
        echo "✓ Redirected correctly\n";
        echo "Redirect to: " . $response->headers->get('Location') . "\n";
    }
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\n\n";

// Second test: with authentication
echo "Test 2: Access dashboard WITH authentication\n";
echo "Expected: Dashboard page displayed\n";

$admin = \App\Models\Admin::first();
if (!$admin) {
    echo "✗ No admin found\n";
    exit(1);
}

// Authenticate
\Illuminate\Support\Facades\Auth::guard('admin')->login($admin);

$request2 = \Illuminate\Http\Request::create('/admin/dashboard', 'GET');
try {
    $response2 = $kernel->handle($request2);
    echo "Status: " . $response2->getStatusCode() . "\n";
    if ($response2->getStatusCode() === 200) {
        echo "✓ Dashboard loaded successfully\n";
        echo "Content length: " . strlen($response2->getContent()) . " bytes\n";
    }
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
