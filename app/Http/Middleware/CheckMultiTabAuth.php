<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CheckMultiTabAuth
{
    public function handle(Request $request, Closure $next)
    {
        // Skip for login route and API routes
        if ($request->is('login') || $request->is('check-auth')) {
            return $next($request);
        }
        
        // Check if user is authenticated
        if (!Session::has('user_id')) {
            return redirect()->route('login')->with('error', 'Please login to continue.');
        }
        
        // Check last activity (optional: implement session timeout)
        $lastActivity = Session::get('last_activity');
        if ($lastActivity && (now()->timestamp - $lastActivity) > config('session.lifetime') * 60) {
            Session::flush();
            return redirect()->route('login')->with('error', 'Session expired. Please login again.');
        }
        
        // Update last activity
        Session::put('last_activity', now()->timestamp);
        
        return $next($request);
    }
}