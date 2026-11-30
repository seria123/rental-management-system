<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceMode extends Model
{
    protected $fillable = [
        'is_active',
        'title',
        'message',
        'allowed_ips',
        'secret',
        'scheduled_at',
        'started_at',
        'ended_at',
        'activated_by',
        'deactivated_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'scheduled_at' => 'datetime',
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

    public function activator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'activated_by');
    }

    public function deactivator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deactivated_by');
    }

    public static function getActive(): ?self
    {
        return self::where('is_active', true)->first();
    }

    public function activate(User $user): void
    {
        $this->update([
            'is_active' => true,
            'started_at' => now(),
            'activated_by' => $user->id,
        ]);
    }

    public function deactivate(User $user): void
    {
        $this->update([
            'is_active' => false,
            'ended_at' => now(),
            'deactivated_by' => $user->id,
        ]);
    }

    public function getAllowedIpsArray(): array
    {
        if (! $this->allowed_ips) {
            return [];
        }
        return array_map('trim', explode(',', $this->allowed_ips));
    }

    public function isIpAllowed(string $ip): bool
    {
        if (! $this->is_active) {
            return true;
        }

        $allowedIps = $this->getAllowedIpsArray();
        if (empty($allowedIps)) {
            return false;
        }

        foreach ($allowedIps as $allowedIp) {
            if ($this->ipMatches($ip, $allowedIp)) {
                return true;
            }
        }

        return false;
    }

    protected function ipMatches(string $ip, string $pattern): bool
    {
        // Support CIDR notation
        if (str_contains($pattern, '/')) {
            return $this->ipInCidr($ip, $pattern);
        }

        // Support wildcards
        if (str_contains($pattern, '*')) {
            $regex = '^' . str_replace('*', '.*', preg_quote($pattern, '/')) . '$';
            return (bool) preg_match($regex, $ip);
        }

        return $ip === $pattern;
    }

    protected function ipInCidr(string $ip, string $cidr): bool
    {
        [$subnet, $mask] = explode('/', $cidr);
        $ipLong = ip2long($ip);
        $subnetLong = ip2long($subnet);
        $maskLong = ~((1 << (32 - (int) $mask)) - 1);

        return ($ipLong & $maskLong) === ($subnetLong & $maskLong);
    }
}