<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! $request->user()) {
            return redirect()->route('login')
                ->with('error', __('messages.please_login'));
        }

        if (! in_array($request->user()->role, $roles, true)) {
            abort(403, __('messages.unauthorized_action'));
        }

        return $next($request);
    }
}
