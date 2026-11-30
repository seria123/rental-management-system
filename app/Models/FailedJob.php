<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FailedJob extends Model
{
    protected $table = 'failed_jobs';

    protected $fillable = [
        'uuid',
        'connection',
        'queue',
        'payload',
        'exception',
        'exception_class',
        'failed_at',
        'status',
        'retry_count',
        'resolution_notes',
        'resolved_by',
        'resolved_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'failed_at' => 'datetime',
        'resolved_at' => 'datetime',
        'retry_count' => 'integer',
    ];

    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public function isPending(): bool
    {
        return in_array($this->status, ['failed', 'retrying']);
    }

    public function isResolved(): bool
    {
        return in_array($this->status, ['resolved', 'ignored']);
    }

    public function getPayloadDecoded(): array
    {
        return is_array($this->payload) ? $this->payload : json_decode($this->payload, true) ?? [];
    }

    public function getJobName(): string
    {
        $payload = $this->getPayloadDecoded();
        return $payload['job'] ?? $payload['displayName'] ?? 'Unknown Job';
    }

    public function scopePending($query)
    {
        return $query->whereIn('status', ['failed', 'retrying']);
    }

    public function scopeResolved($query)
    {
        return $query->whereIn('status', ['resolved', 'ignored']);
    }
}