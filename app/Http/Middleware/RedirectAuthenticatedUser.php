<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectAuthenticatedUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Redirect an Authenticated User to dashboard
        if(Auth::check() && $request->routeIs('admin.login')) {
            return redirect()->route('admin.dashboard');
        }

        // Redirect No Authenticated User to Admin Login page
        if(!Auth::check() && $request->routeIs('admin.dashboard')){
            return redirect()->route('admin.login');

        }
        return $next($request);
    }
}
