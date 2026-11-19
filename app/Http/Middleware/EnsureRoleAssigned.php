<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRoleAssigned
{
    /**
     * Keep self-registered accounts inside the pending-approval area until an
     * administrator assigns them an access role.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (
            $user
            && $user->isRole(User::ROLE_PENDING)
            && ! $request->routeIs('role.pending', 'profile.*')
        ) {
            return redirect()->route('role.pending');
        }

        return $next($request);
    }
}
