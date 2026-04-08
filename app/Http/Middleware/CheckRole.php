<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response 
    { 
        // Cek apakah user login dan apakah role-nya sesuai dengan yang diizinkan 
        if (!Auth::check() || !in_array(Auth::user()->role, $roles)) { 
            abort(403, 'Akses Ditolak'); 
        }
        return $next($request);
    }
}