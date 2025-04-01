<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use function abort;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    // public function handle($request, Closure $next, $role)
    // {
    //     if (auth()->user() && auth()->user()->role === $role) {
    //         return $next($request);
    //     }
    //     return redirect()->route('index'); // Chuyển hướng về trang chủ nếu không có quyền
    // }

    public function handle($request, Closure $next, $role = null)
    {
        // if (!Auth::check() && !request()->is('login')) {
        //     return redirect()->route('login');
        // }    
    
        if ($role !== null && Auth::user()->role !== $role) {
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }

}
