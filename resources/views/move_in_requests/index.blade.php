@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    @php
        $isManagement = $isManagement ?? false;
    @endphp

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="fw-bold mb-1">Move-In Requests</h2>
            <p class="text-muted mb-0">
                @if ($isManagement)
                    Review tenant move-in requests for vacant units, approve or reject.
                @elseif (isset($properties))
                    View move-in requests for your assigned properties.
                @else
                    Track the move-in requests you have submitted.
                @endif
            </p>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            @if ($isManagement)
                @if (isset($tenants) && $tenants->isNotEmpty())
                    <form action="#" method="GET" class="d-flex gap-2"
                        onsubmit="const t = this.querySelector('select').value; if (!t) return false; window.location = '{{ url('/tenants') }}/' + t + '/move-in/create';">
                        <select class="form-select" required>
                            <option value="">Create for tenant…</option>
                            @foreach ($tenants as $tenantOption)
                                <option value="{{ $tenantOption->id }}">
                                    {{ $tenantOption->name }} — {{ $tenantOption->unit?->unit_number ?? 'No unit' }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-primary text-nowrap">
                            <i class="fas fa-plus me-1"></i> New Request
                        </button>
                    </form>
                @endif
            @elseif (! empty($canCreateRequest) && isset($tenant))
                <a href="{{ route('tenants.move-in.create', $tenant->id) }}" class="btn btn-primary">
                    <i class="fas fa-sign-in-alt me-2"></i> Request Move-In
                </a>
            @endif
        </div>
    </div>

    @if ($requests->isEmpty())
        <div class="text-center py-5">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-slate-100 text-slate-500 mb-3">
                <i class="fas fa-inbox text-2xl"></i>
            </div>
            <h3 class="text-lg font-semibold text-slate-900">No move-in requests</h3>
            <p class="text-slate-500">
                @if ($isManagement || isset($properties))
                    Tenants will submit move-in requests here when they want to move into vacant units.
                @else
                    You have not submitted a move-in request yet.
                @endif
            </p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        @if ($isManagement || isset($properties))
                            <th>Tenant</th>
                        @endif
                        <th>Unit</th>
                        <th>Property</th>
                        <th>Move-In Date</th>
                        <th>Reason</th>
                        <th>Monthly Rent</th>
                        <th>Status</th>
                        @if ($isManagement || isset($properties))
                            <th>Actions</th>
                        @else
                            <th>Manager Response</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ($requests as $request)
                        <tr>
                            @if ($isManagement || isset($properties))
                                <td>
                                    <div class="fw-semibold">{{ $request->tenant->name ?? 'N/A' }}</div>
                                    <small class="text-muted">{{ $request->tenant->phone ?? 'No phone' }}</small>
                                </td>
                            @endif
                            <td>{{ $request->unit->unit_number ?? 'N/A' }}</td>
                            <td>{{ $request->unit->property->name ?? 'N/A' }}</td>
                            <td>{{ $request->requested_move_in_date?->format('d M Y') ?? 'N/A' }}</td>
                            <td>{{ $request->reason ?: '—' }}</td>
                            <td>KSh {{ number_format((float) ($request->unit->monthly_rent ?? 0), 2) }}</td>
                            <td>
                                <span class="badge
                                    @if($request->status === 'pending') bg-warning text-dark
                                    @elseif($request->status === 'approved') bg-success
                                    @elseif($request->status === 'rejected') bg-danger
                                    @elseif($request->status === 'completed') bg-secondary
                                    @endif
                                ">
                                    {{ ucwords(str_replace('_', ' ', $request->status)) }}
                                </span>
                            </td>
                            @if ($isManagement || isset($properties))
                                <td>
                                    @if ($request->isPending())
                                        <form action="{{ route('move-in-requests.approve', $request->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Approve this move-in request?')">
                                                Approve
                                            </button>
                                        </form>
                                        <form action="{{ route('move-in-requests.reject', $request->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Reject this move-in request?')">
                                                Reject
                                            </button>
                                        </form>
                                    @elseif ($request->isApproved())
                                        <form action="{{ route('move-in-requests.complete', $request->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-primary" onclick="return confirm('Mark move-in as completed?')">
                                                Mark Completed
                                            </button>
                                        </form>
                                    @elseif ($request->isCompleted())
                                        <span class="badge bg-secondary">Completed</span>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                            @else
                                <td>
                                    @if ($request->notes)
                                        <span class="small text-slate-700">{{ $request->notes }}</span>
                                    @elseif ($request->rejection_reason)
                                        <span class="small text-danger">{{ $request->rejection_reason }}</span>
                                    @else
                                        <span class="text-muted small">Awaiting response</span>
                                    @endif

                                    @if ($request->isCompleted() && $request->actual_move_in_date)
                                        <div class="small text-muted mt-1">
                                            Actual move-in: {{ $request->actual_move_in_date->format('d M Y') }}
                                        </div>
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if ($requests->hasPages())
                <div class="mt-4">
                    {{ $requests->links() }}
                </div>
            @endif
        </div>
    @endif
</div>
@endsection