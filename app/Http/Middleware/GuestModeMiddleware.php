<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GuestModeMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()) {
            return $next($request);
        }

        $guestMode =
            session('guest_mode') ||
            $request->cookie('guest_mode') === '1';

        if ($guestMode) {

            if ($request->routeIs('tasks.create')) {
                return redirect()->route('guest.tasks.create');
            }

            if ($request->routeIs('tasks.show')) {
                return redirect()->route(
                    'guest.tasks.show',
                    $request->route('task')
                );
            }

            if ($request->routeIs('tasks.edit')) {
                return redirect()->route(
                    'guest.tasks.edit',
                    $request->route('task')
                );
            }

            return redirect()->route('guest.tasks');
        }

        return redirect()->route('login');
    }
}
