<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Middleware\Authenticate as Middleware;

class AdminAuth extends Middleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string[]  ...$guards
     * @return mixed
     */
    public function handle($request, Closure $next, ...$guards)
    {
        \Log::info('AdminAuth::handle called - Path: ' . $request->path());
        \Log::info('Auth check: ' . (auth('admin')->check() ? 'true' : 'false'));
        
        if (auth('admin')->check()) {
            \Log::info('Authenticated, allowing access');
            return $next($request);
        }
        
        \Log::info('Not authenticated, redirecting to login');
        return redirect()->route('admin.login.form');
    }

    /**
     * Get the guards to check during authentication.
     *
     * @return array
     */
    protected function guards()
    {
        return ['admin'];
    }
}
