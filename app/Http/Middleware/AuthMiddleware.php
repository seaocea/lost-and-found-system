<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Session;

class AuthMiddleware
{
    public function handle($request, Closure $next)
    {
        if (!Session::has('user')) {
            // ===== SIMPAN URL TUJUAN KE SESSION =====
            $currentUrl = $request->fullUrl();
            Session::put('redirect_after_login', $currentUrl);
            
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu');
        }
        
        return $next($request);
    }
}