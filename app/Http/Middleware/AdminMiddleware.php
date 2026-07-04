<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user()) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthenticated'
            ], 401);
        }

        if ($request->user()->role_id !== 1) {
            return response()->json([
                'status' => false,
                'message' => 'Access denied (Admin only)'
            ], 403);
        }

        return $next($request);
    }
}