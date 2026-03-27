<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticate
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards)? [null] : $guards;
        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
        
            
                if (Auth::check() && Auth::user()->role == 'student') {
                    return redirect('/dashboard');
                }elseif (Auth::check() && Auth::user()->role == 'admin') {
                    return redirect('/admin/dashboard');
                }elseif (Auth::check() && Auth::user()->role == 'staff') {
                    return redirect('/staff/dashboard');
                }
            }
        }
        return $next($request);
    }
}

