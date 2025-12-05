<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function test()
    {
        return response()->json([
            'status' => 'OK',
            'message' => 'Test endpoint working',
            'auth_guard' => 'admin',
            'user' => auth('admin')->user(),
        ]);
    }

    public function testDashboard()
    {
        if (!auth('admin')->check()) {
            return redirect('/admin/login')->withErrors('Not authenticated');
        }

        return view('admin.dashboard');
    }
}
