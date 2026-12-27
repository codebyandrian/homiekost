<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $user = Auth::user();

        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // Redirect sesuai role jika mencoba akses route yang tidak berhak
        return match ($user->role) {
            'admin' => redirect('/admin/dashboard'),
            'owner' => redirect('/owner/dashboard'),
            default => redirect('/tenant/dashboard'),
        };
    }
}