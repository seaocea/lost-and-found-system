<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Session::has('user')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu');
        }
        
        $user = Session::get('user');
        if ($user->role !== 'admin') {
            return redirect('/user/dashboard')->with('error', 'Akses ditolak! Anda bukan admin.');
        }
        
        return $next($request);
    }
}