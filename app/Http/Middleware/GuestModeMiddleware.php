<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GuestModeMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (session('guest_mode') && !$request->user()) {
            return redirect()->route('guest.tasks');
        }

        return $next($request);
    }
}
