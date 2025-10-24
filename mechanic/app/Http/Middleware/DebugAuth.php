<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class DebugAuth
{
    public function handle(Request $request, Closure $next)
    {
        Log::info('Debug Auth Middleware', [
            'url' => $request->url(),
            'method' => $request->method(),
            'user_authenticated' => Auth::check(),
            'user_id' => Auth::id(),
            'session_id' => session()->getId(),
            'headers' => $request->headers->all(),
            'cookies' => $request->cookies->all()
        ]);

        return $next($request);
    }
}