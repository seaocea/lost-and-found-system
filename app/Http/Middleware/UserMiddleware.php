<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class UserMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Session::has('user')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu');
        }
        
        $user = Session::get('user');
        if ($user->role === 'admin') {
            return redirect('/admin/dashboard')->with('error', 'Anda login sebagai admin, tidak bisa mengakses halaman user');
        }
        
        return $next($request);
    }
}