<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Jika pengguna belum login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Jika pengguna bukan admin
        if (Auth::user()->role != 'admin') {
            return redirect('/');
        }

        // Jika pengguna adalah admin
        return $next($request);
    }
}
