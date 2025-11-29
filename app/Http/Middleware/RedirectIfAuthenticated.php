<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            // Redirect authenticated users to their dashboard
            $role = Auth::user()->role;
            return $role === 'admin' 
                ? redirect()->route('admin.dashboard')
                : redirect()->route('karyawan.dashboard');
        }

        return $next($request);
    }
}
