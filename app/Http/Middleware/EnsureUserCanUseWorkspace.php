<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserCanUseWorkspace
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        abort_unless(
            $user && ($user->isAdmin() || $user->org_id !== null),
            403,
            'Your account is not assigned to an organization.'
        );

        return $next($request);
    }
}
