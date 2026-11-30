<?php

namespace App\Http\Middleware\Filament;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminPanelRateLimit
{
    protected int $maxAttempts = 60;
    protected int $decayMinutes = 1;

    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('web')->user();
        
        // Skip rate limiting for admins
        if ($user && $user->isRole('admin')) {
            return $next($request);
        }

        $key = $this->getRateLimitKey($request, $user);
        
        if (RateLimiter::tooManyAttempts($key, $this->maxAttempts)) {
            $seconds = RateLimiter::availableIn($key);
            
            return response()->json([
                'message' => 'Too many requests. Please try again later.',
                'retry_after' => $seconds,
            ], 429);
        }

        RateLimiter::hit($key, $this->decayMinutes * 60);

        $response = $next($request);

        // Add rate limit headers
        $response->headers->set('X-RateLimit-Limit', $this->maxAttempts);
        $response->headers->set('X-RateLimit-Remaining', RateLimiter::remaining($key, $this->maxAttempts));
        $response->headers->set('X-RateLimit-Reset', RateLimiter::availableIn($key));

        return $response;
    }

    protected function getRateLimitKey(Request $request, $user): string
    {
        $ip = $request->ip();
        $userId = $user?->id ?? 'guest';
        
        return "admin_panel:{$userId}:{$ip}";
    }
}