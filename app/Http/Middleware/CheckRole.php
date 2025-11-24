<?php

namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, $role)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        // Cek apakah role user sesuai dengan yang diminta route
        if (Auth::user()->role == $role) {
            return $next($request);
        }

        // Jika Admin mencoba akses halaman Guest atau sebaliknya, arahkan sesuai role
        if (Auth::user()->role == 'admin') {
            return redirect('/admin/dashboard');
        }
        
        return redirect('/home');
    }
}