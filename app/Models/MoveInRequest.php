<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MoveInRequest extends Model
{
    protected $fillable = [
        'tenant_id',
        'unit_id',
        'lease_id',
        'property_id',
        'requested_move_in_date',
        'status',
        'reason',
        'notes',
        'approved_at',
        'approved_by',
        'rejection_reason',
        'actual_move_in_date',
    ];

    protected function casts(): array
    {
        return [
            'requested_move_in_date' => 'date',
            'approved_at' => 'date',
            'actual_move_in_date' => 'date',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function lease(): BelongsTo
    {
        return $this->belongsTo(Lease::class);
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }
}
