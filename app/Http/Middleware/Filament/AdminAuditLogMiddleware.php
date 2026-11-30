<?php

namespace App\Http\Middleware\Filament;

use App\Models\AdminAuditLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminAuditLogMiddleware
{
    protected array $ignoredRoutes = [
        '_ignition',
        'telescope',
        'horizon',
        'filament/widgets',
        'filament/notifications',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only log write operations
        if (! in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            return $response;
        }

        // Skip ignored routes
        $path = $request->path();
        foreach ($this->ignoredRoutes as $ignored) {
            if (str_starts_with($path, $ignored)) {
                return $response;
            }
        }

        $user = Auth::guard('web')->user();
        
        if (! $user) {
            return $response;
        }

        // Don't log for non-admin users in admin panel
        if (! $user->isRole('admin')) {
            return $response;
        }

        // Queue the audit log creation
        AdminAuditLog::create([
            'user_id' => $user->id,
            'action' => $this->getActionName($request),
            'resource_type' => $this->getResourceType($request),
            'resource_id' => $this->getResourceId($request),
            'old_values' => $this->getOldValues($request),
            'new_values' => $this->getNewValues($request),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'url' => $request->fullUrl(),
            'method' => $request->method(),
            'status_code' => $response->getStatusCode(),
        ]);

        return $response;
    }

    protected function getActionName(Request $request): string
    {
        $method = $request->method();
        $path = $request->path();

        if (str_contains($path, '/create')) {
            return 'create';
        }
        if (str_contains($path, '/edit')) {
            return 'update';
        }
        if (str_contains($path, '/delete') || $method === 'DELETE') {
            return 'delete';
        }
        if ($method === 'POST') {
            return 'create';
        }
        if (in_array($method, ['PUT', 'PATCH'])) {
            return 'update';
        }

        return strtolower($method);
    }

    protected function getResourceType(Request $request): ?string
    {
        $path = $request->path();
        
        // Extract resource type from Filament URLs
        if (preg_match('/\/admin\/([^\/]+)/', $path, $matches)) {
            return $matches[1];
        }

        return null;
    }

    protected function getResourceId(Request $request): ?string
    {
        $path = $request->path();
        
        // Extract ID from URL like /admin/users/123/edit
        if (preg_match('/\/admin\/[^\/]+\/(\d+)/', $path, $matches)) {
            return $matches[1];
        }

        // Check for bulk actions
        if ($request->has('records')) {
            return 'bulk:' . implode(',', $request->input('records', []));
        }

        return null;
    }

    protected function getOldValues(Request $request): ?array
    {
        // For update operations, we'd need to fetch the old values
        // This is a simplified version - in production you'd want to 
        // capture this before the update happens
        return null;
    }

    protected function getNewValues(Request $request): ?array
    {
        $input = $request->except(['_token', '_method', 'records', 'action']);
        
        if (empty($input)) {
            return null;
        }

        // Remove sensitive fields
        unset($input['password'], $input['password_confirmation'], $input['api_token']);
        
        return $input;
    }
}