<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.admin');
        $this->middleware('role:admin');
    }

    /**
     * Display a listing of admins
     */
    public function index()
    {
        $admins = Admin::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.admin-management.index', compact('admins'));
    }

    /**
     * Show the form for creating a new admin
     */
    public function create()
    {
        return view('admin.admin-management.create');
    }

    /**
     * Store a newly created admin
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:admins',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,moderator',
            'is_active' => 'boolean',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        Admin::create($validated);

        return redirect()->route('admin.admin-management.index')
                        ->with('success', 'Admin berhasil ditambahkan.');
    }

    /**
     * Show the form for editing an admin
     */
    public function edit(Admin $admin)
    {
        \Log::info('AdminManagementController::edit called', [
            'admin_exists' => $admin->exists,
            'admin_id' => $admin->id ?? 'null',
            'admin_email' => $admin->email ?? 'null',
            'admin_attributes' => $admin->getAttributes(),
        ]);
        return view('admin.admin-management.edit', compact('admin'));
    }

    /**
     * Update an admin
     */
    public function update(Request $request, Admin $admin)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email,' . $admin->id,
            'role' => 'required|in:admin,moderator',
            'is_active' => 'boolean',
        ]);

        // Jika password diisi, update password juga
        if ($request->filled('password')) {
            $request->validate([
                'password' => 'string|min:8|confirmed',
            ]);
            $validated['password'] = Hash::make($request->password);
        }

        $admin->update($validated);

        return redirect()->route('admin.admin-management.index')
                        ->with('success', 'Admin berhasil diperbarui.');
    }

    /**
     * Delete an admin
     */
    public function destroy(Admin $admin)
    {
        // Jangan hapus diri sendiri
        if (auth('admin')->id() === $admin->id) {
            return redirect()->route('admin.admin-management.index')
                            ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $admin->delete();

        return redirect()->route('admin.admin-management.index')
                        ->with('success', 'Admin berhasil dihapus.');
    }
}
