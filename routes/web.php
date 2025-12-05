<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\Admin\AdminManagementController;
use App\Http\Controllers\Admin\LayananController as AdminLayananController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [HomeController::class, 'index']);
Route::get('/informasi', [HomeController::class, 'informasi'])->name('informasi');
Route::get('/pengumuman/{id}', [HomeController::class, 'detailPengumuman'])->name('pengumuman.detail');
Route::get('/list_layanan', [LayananController::class, 'listLayanan']);
Route::get('/detail_layanan/{id}', [LayananController::class, 'detailLayanan'])->name('layanan.detail');
Route::get('/form_layanan/{id}', [LayananController::class, 'formLayanan'])->name('layanan.form');
Route::post('/submit_permohonan/{id}', [LayananController::class, 'submitPermohonan'])->name('layanan.submit');

// Admin Auth Routes
Route::get('/admin/login', [AuthController::class, 'loginForm'])->name('admin.login.form');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Debug routes
Route::get('/admin/debug', function () {
    return response()->json([
        'auth_check' => auth('admin')->check(),
        'user' => auth('admin')->user(),
        'session_id' => session()->getId(),
        'session_all' => session()->all(),
    ]);
});

Route::post('/admin/test-login', function (Illuminate\Http\Request $request) {
    $email = $request->input('email', 'admin@pendma.id');
    $password = $request->input('password', 'password123');
    
    // Debug logs
    \Log::info('=== TEST LOGIN START ===');
    \Log::info('Email: ' . $email);
    
    $admin = \App\Models\Admin::where('email', $email)->first();
    
    if (!$admin) {
        \Log::error('Admin not found: ' . $email);
        return response()->json(['error' => 'Admin not found', 'email' => $email, 'code' => 'ADMIN_NOT_FOUND']);
    }
    
    \Log::info('Admin found: ID=' . $admin->id);
    
    if (!Illuminate\Support\Facades\Hash::check($password, $admin->password)) {
        \Log::error('Password mismatch for: ' . $email);
        return response()->json(['error' => 'Password mismatch', 'code' => 'PASSWORD_MISMATCH']);
    }
    
    \Log::info('Password verified');
    
    if (!$admin->is_active) {
        \Log::error('Admin not active: ' . $email);
        return response()->json(['error' => 'Admin not active', 'code' => 'ADMIN_NOT_ACTIVE']);
    }
    
    \Log::info('Admin is active');
    
    // Attempt login
    \Log::info('Attempting Auth::guard(admin)->login()');
    Illuminate\Support\Facades\Auth::guard('admin')->login($admin);
    
    // Check if login worked
    $isAuthenticated = Illuminate\Support\Facades\Auth::guard('admin')->check();
    \Log::info('After login, Auth::guard(admin)->check() = ' . ($isAuthenticated ? 'true' : 'false'));
    
    if ($isAuthenticated) {
        $user = Illuminate\Support\Facades\Auth::guard('admin')->user();
        \Log::info('Current user email: ' . $user->email);
    }
    
    $admin->update(['last_login' => now()]);
    
    \Log::info('=== TEST LOGIN SUCCESS ===');
    
    return response()->json([
        'success' => true,
        'message' => 'Login successful',
        'is_authenticated' => $isAuthenticated,
        'user' => $admin,
        'session_id' => session()->getId(),
        'redirect' => '/admin/dashboard'
    ]);
});

// Test: Dashboard without middleware
Route::get('/admin/dashboard-test', function () {
    if (auth('admin')->check()) {
        return view('admin.dashboard');
    }
    return "Not authenticated";
});

// Debug: Check database tables
Route::get('/admin/check-db', function () {
    try {
        $tables = \DB::select("SHOW TABLES");
        $tableNames = array_map(function($t) { 
            return (array)$t[array_keys((array)$t)[0]]; 
        }, $tables);
        
        $adminCount = 0;
        $pengumumanCount = 0;
        
        try {
            $adminCount = \DB::table('admins')->count();
        } catch (\Exception $e) {
            // Table doesn't exist
        }
        
        try {
            $pengumumanCount = \DB::table('pengumuman')->count();
        } catch (\Exception $e) {
            // Table doesn't exist
        }
        
        return response()->json([
            'database' => env('DB_DATABASE'),
            'connection' => env('DB_CONNECTION'),
            'tables' => $tableNames,
            'admin_count' => $adminCount,
            'pengumuman_count' => $pengumumanCount,
            'timestamp' => now()->toDateTimeString()
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'timestamp' => now()->toDateTimeString()
        ], 500);
    }
});

// Debug: Run migrations
Route::get('/admin/run-migrations', function () {
    try {
        \Artisan::call('migrate', ['--force' => true]);
        $output = \Artisan::output();
        
        return response()->json([
            'success' => true,
            'message' => 'Migrations executed',
            'output' => $output,
            'timestamp' => now()->toDateTimeString()
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'timestamp' => now()->toDateTimeString()
        ], 500);
    }
});

// Debug: Seed database
Route::get('/admin/seed-db', function () {
    try {
        \Artisan::call('db:seed', ['--force' => true]);
        $output = \Artisan::output();
        
        return response()->json([
            'success' => true,
            'message' => 'Database seeded',
            'output' => $output,
            'timestamp' => now()->toDateTimeString()
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'timestamp' => now()->toDateTimeString()
        ], 500);
    }
});

// Debug: Force login as admin
Route::get('/admin/force-login', function () {
    try {
        $admin = \App\Models\Admin::where('email', 'admin@pendma.id')->first();
        
        if (!$admin) {
            return response()->json([
                'error' => 'Admin not found',
                'tried_email' => 'admin@pendma.id'
            ], 404);
        }
        
        auth('admin')->login($admin);
        
        return response()->json([
            'success' => true,
            'message' => 'Logged in as ' . $admin->email,
            'admin_id' => $admin->id,
            'is_authenticated' => auth('admin')->check(),
            'redirect' => '/admin/dashboard'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage()
        ], 500);
    }
});

// Debug: Check admins data
Route::get('/admin/check-admins', function () {
    $admins = \App\Models\Admin::all();
    return response()->json([
        'total' => count($admins),
        'admins' => $admins->map(function($a) {
            return [
                'id' => $a->id,
                'nama' => $a->nama,
                'email' => $a->email,
                'is_active' => $a->is_active,
                'created_at' => $a->created_at
            ];
        })
    ]);
});

// Debug: Add test admin
Route::get('/admin/add-test-admin', function () {
    try {
        $admin = \App\Models\Admin::create([
            'nama' => 'Test Admin ' . rand(1000, 9999),
            'email' => 'test' . rand(1000, 9999) . '@test.local',
            'password' => \Illuminate\Support\Facades\Hash::make('password123'),
            'role' => 'admin',
            'is_active' => true
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Admin berhasil ditambahkan',
            'admin' => [
                'id' => $admin->id,
                'nama' => $admin->nama,
                'email' => $admin->email
            ]
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'line' => $e->getLine(),
            'file' => $e->getFile()
        ], 500);
    }
});

// Debug: Test admin form submission
Route::post('/admin/test-admin-store', function (\Illuminate\Http\Request $request) {
    try {
        \Log::info('Admin store test', $request->all());
        
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,moderator',
            'is_active' => 'boolean',
        ]);

        \Log::info('Validation passed', $validated);

        $validated['password'] = \Illuminate\Support\Facades\Hash::make($validated['password']);

        $admin = \App\Models\Admin::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Admin berhasil ditambahkan',
            'admin' => $admin
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
            'line' => $e->getLine(),
            'file' => $e->getFile()
        ], 500);
    }
});

// Debug: Test admin form page
Route::get('/admin/test-form', function () {
    return view('admin.test-admin-form');
});

// Debug: Admin management test page
Route::get('/admin/test-management', function () {
    return view('admin.test-management');
});

// Debug: Test edit admin
Route::get('/admin/test-edit/{id}', function ($id) {
    try {
        $admin = \App\Models\Admin::findOrFail($id);
        return response()->json([
            'success' => true,
            'admin' => [
                'id' => $admin->id,
                'nama' => $admin->nama,
                'email' => $admin->email,
                'role' => $admin->role,
                'is_active' => $admin->is_active,
                'created_at' => $admin->created_at,
                'updated_at' => $admin->updated_at,
                'last_login' => $admin->last_login
            ]
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage()
        ], 500);
    }
});

// Debug: Test update admin
Route::post('/admin/test-update/{id}', function (\Illuminate\Http\Request $request, $id) {
    try {
        $admin = \App\Models\Admin::findOrFail($id);
        
        \Log::info('Update admin test', [
            'admin_id' => $id,
            'request_data' => $request->all()
        ]);
        
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email,' . $id,
            'role' => 'required|in:admin,moderator',
            'is_active' => 'boolean',
        ]);

        if ($request->filled('password')) {
            $request->validate([
                'password' => 'string|min:8|confirmed',
            ]);
            $validated['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        $admin->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Admin berhasil diperbarui',
            'admin' => $admin
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'line' => $e->getLine()
        ], 500);
    }
});

// Debug: Test delete admin
Route::post('/admin/test-delete/{id}', function ($id) {
    try {
        $currentAdmin = auth('admin')->user();
        
        if (!$currentAdmin) {
            return response()->json([
                'error' => 'Not authenticated'
            ], 401);
        }
        
        $admin = \App\Models\Admin::findOrFail($id);
        
        if ($currentAdmin->id === $admin->id) {
            return response()->json([
                'error' => 'Anda tidak dapat menghapus akun Anda sendiri'
            ], 403);
        }
        
        \Log::info('Delete admin test', [
            'admin_id' => $id,
            'current_user' => $currentAdmin->id
        ]);
        
        $admin->delete();
        
        // Verify deleted
        $stillExists = \App\Models\Admin::where('id', $id)->exists();
        
        return response()->json([
            'success' => true,
            'message' => 'Admin berhasil dihapus',
            'still_exists_in_db' => $stillExists
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'line' => $e->getLine()
        ], 500);
    }
});

// Debug: Routes debug page
Route::get('/admin/debug-routes', function () {
    return view('admin.debug-routes');
});

// Admin Dashboard Routes (Protected)
Route::middleware('auth.admin')->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
    
    // Pengumuman management
    Route::resource('admin/pengumuman', PengumumanController::class)->names('admin.pengumuman');
    
    // Admin management - use 'admin' as parameter name instead of 'admin_management'
    Route::resource('admin/admin-management', AdminManagementController::class)
        ->names('admin.admin-management')
        ->parameters(['admin-management' => 'admin']);
    
    // Layanan management
    Route::resource('admin/layanan', AdminLayananController::class)->names('admin.layanan');
});

