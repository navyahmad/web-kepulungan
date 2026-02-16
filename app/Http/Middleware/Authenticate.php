<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Authenticate
{
    /**
     * Pastikan user sudah login sebelum mengakses route yang dilindungi.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            // Jika request mengharapkan JSON, kirimkan response 401
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            // Jika belum login, arahkan ke halaman login
            return redirect()->route('login');
        }

        return $next($request);
    }
}


