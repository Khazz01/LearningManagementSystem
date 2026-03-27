<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class UserOnline
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {   
         if (auth()->check()) {
            $expireTime = Carbon::now()->addSeconds(15);
            Cache::put('user-is-online'. auth()->user()->id, true, $expireTime);
            User::where('id', Auth::user()->id)->update([
                'last_seen' => Carbon::now()
            ]);
        }

        Log::info('UserOnline middleware ran for user ID: ' . auth()->id());
        return $next($request);

    }
}
