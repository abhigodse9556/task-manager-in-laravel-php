<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GuestModeMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Authenticated users can access the normal task routes.
        if ($request->user()) {
            return $next($request);
        }

        // Guest mode is active.
        if (
            session('guest_mode') ||
            $request->cookie('guest_mode') === '1'
        ) {
            return redirect()->route('guest.tasks');
        }

        // Normal unauthenticated visitor.
        return redirect()->route('login');
    }
}
