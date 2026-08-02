<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     * Usage: middleware('permission:upload_content')
     */
    public function handle(Request $request, Closure $next, string ...$permissions): Response
    {
        if (!$request->user()) {
            return redirect()->route('login');
        }

        foreach ($permissions as $permission) {
            if (!$request->user()->hasPermission($permission)) {
                abort(403, 'Unauthorized. You do not have the required permission: ' . e($permission));
            }
        }

        return $next($request);
    }
}
