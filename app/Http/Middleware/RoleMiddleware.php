<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): 
     * (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $role): Response
    {   

        // if (auth()->check()) {
        //     $expireTime = Carbon::now()->addMinutes(1);
        //     Cache::put('user-is-online'. auth()->user()->id, true, $expireTime);
        //     User::where('id', Auth::user()->id)->update([
        //         'last_seen' => Carbon::now()
        //     ]);
        // }

        $userRole = auth()->user()->role;
        $userRoler = $request->user()->role;
        if ($userRole === 'student' && $role !== 'student') {
            return redirect("dashboard");
        }elseif ($userRole === 'admin' && $role === 'student') {
            return redirect()->route("admin.dashboard");
         }elseif ($userRole === 'staff' && $role === 'student') {
            return redirect('/staff/dashboard');
        }elseif ($userRole === 'admin' && $role === 'staff') {
            return redirect('/admin/dashboard');
        }elseif ($userRole === 'staff' && $role === 'admin') {
            return redirect('/staff/dashboard');
        }
        return $next($request);
        // dd($userRole, $userRoler, $role, $next);

    }
}
