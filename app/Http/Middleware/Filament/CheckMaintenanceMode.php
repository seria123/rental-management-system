<?php

namespace App\Http\Middleware\Filament;

use App\Models\MaintenanceMode;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckMaintenanceMode
{
    public function handle(Request $request, Closure $next): Response
    {
        $maintenance = MaintenanceMode::where('is_active', true)->first();

        if (! $maintenance) {
            return $next($request);
        }

        // Check if maintenance has expired
        if ($maintenance->ends_at && $maintenance->ends_at->isPast()) {
            $maintenance->update(['is_active' => false]);
            return $next($request);
        }

        // Check bypass secret
        $bypassSecret = $request->query('maintenance_bypass');
        if ($bypassSecret && $maintenance->bypass_secret && hash_equals($maintenance->bypass_secret, $bypassSecret)) {
            return $next($request);
        }

        // Check allowed IPs
        $clientIp = $request->ip();
        if ($this->isIpAllowed($clientIp, $maintenance->allowed_ips)) {
            return $next($request);
        }

        // Allow admin users to access during maintenance
        $user = Auth::guard('web')->user();
        if ($user && $user->isRole('admin')) {
            return $next($request);
        }

        // Return maintenance response
        return response()->view('filament.maintenance', [
            'message' => $maintenance->message,
            'endsAt' => $maintenance->ends_at,
        ], 503);
    }

    protected function isIpAllowed(string $clientIp, ?array $allowedIps): bool
    {
        if (! $allowedIps || empty($allowedIps)) {
            return false;
        }

        foreach ($allowedIps as $allowedIp) {
            if ($this->matchIp($clientIp, $allowedIp)) {
                return true;
            }
        }

        return false;
    }

    protected function matchIp(string $clientIp, string $allowedIp): bool
    {
        // Exact match
        if ($clientIp === $allowedIp) {
            return true;
        }

        // CIDR notation
        if (str_contains($allowedIp, '/')) {
            return $this->matchCidr($clientIp, $allowedIp);
        }

        // Wildcard support
        if (str_contains($allowedIp, '*')) {
            $pattern = str_replace('*', '.*', preg_quote($allowedIp, '/'));
            return (bool) preg_match('/^' . $pattern . '$/', $clientIp);
        }

        return false;
    }

    protected function matchCidr(string $ip, string $cidr): bool
    {
        [$subnet, $mask] = explode('/', $cidr);
        
        if (! filter_var($subnet, FILTER_VALIDATE_IP)) {
            return false;
        }

        $ipLong = ip2long($ip);
        $subnetLong = ip2long($subnet);
        $maskLong = -1 << (32 - (int) $mask);

        return ($ipLong & $maskLong) === ($subnetLong & $maskLong);
    }
}