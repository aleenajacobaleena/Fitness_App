<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(Response::HTTP_UNAUTHORIZED);
        }

        $roleIds = array_map('intval', $roles);

        if ($roleIds === [] || ! in_array($user->role_id, $roleIds, true)) {
            abort(Response::HTTP_FORBIDDEN, 'You are not allowed to access this resource.');
        }

        return $next($request);
    }
}
