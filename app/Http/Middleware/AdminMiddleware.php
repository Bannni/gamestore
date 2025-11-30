<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        
        // Cek apakah user sudah login dan adalah admin
        if ($user && $user->isAdmin()) {
            return $next($request);
        }
        
        // Jika bukan admin, redirect ke home dengan error message
        return redirect('/')->with('error', 'Unauthorized access. Admin privileges required.');
    }
}