<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->role === 'admin_sarpras') {
            return $next($request);
        }

        return redirect('/login')->withErrors(['email' => 'Akses ditolak. Anda bukan admin.']);
    }
}
