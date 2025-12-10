<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->has('admin_id')) {
            // already logged in → go to dashboard
            return redirect()->route('admin.dashboard');
        }

        return $next($request);
    }
}
