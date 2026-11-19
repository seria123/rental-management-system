@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    @php
        $isManagement = $isManagement ?? false;
    @endphp

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="fw-bold mb-1">Move-Out Requests</h2>
            <p class="text-muted mb-0">
                @if ($isManagement)
                    Review tenant move-out requests, schedule inspections, and process deposits.
                @else
                    Track the move-out requests you have submitted for your tenancy.
                @endif
            </p>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            @if ($isManagement)
                <a href="{{ route('move-out-requests.upcoming') }}" class="btn btn-outline-primary">
                    <i class="fas fa-calendar me-2"></i> Upcoming Move-Outs (5-Day Notice)
                </a>

                @if (isset($tenants) && $tenants->isNotEmpty())
                    <form action="#" method="GET" class="d-flex gap-2"
                        onsubmit="const t = this.querySelector('select').value; if (!t) return false; window.location = '{{ url('/tenants') }}/' + t + '/move-out/create';">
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
                <a href="{{ route('tenants.move-out.create', $tenant->id) }}" class="btn btn-danger">
                    <i class="fas fa-sign-out-alt me-2"></i> Request Move-Out
                </a>
            @endif
        </div>
    </div>

    @if ($requests->isEmpty())
        <div class="text-center py-5">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-slate-100 text-slate-500 mb-3">
                <i class="fas fa-inbox text-2xl"></i>
            </div>
            <h3 class="text-lg font-semibold text-slate-900">No move-out requests</h3>
            <p class="text-slate-500">
                @if ($isManagement)
                    Tenants will submit move-out requests here when they plan to vacate.
                @else
                    You have not submitted a move-out request yet.
                @endif
            </p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        @if ($isManagement)
                            <th>Tenant</th>
                        @endif
                        <th>Unit</th>
                        <th>Property</th>
                        <th>Move-Out Date</th>
                        <th>Reason</th>
                        <th>Deposit</th>
                        <th>Status</th>
                        @if ($isManagement)
                            <th>Actions</th>
                        @else
                            <th>Owner Response</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ($requests as $request)
                        <tr>
                            @if ($isManagement)
                                <td>
                                    <div class="fw-semibold">{{ $request->tenant->name ?? 'N/A' }}</div>
                                    <small class="text-muted">{{ $request->tenant->phone ?? 'No phone' }}</small>
                                </td>
                            @endif
                            <td>{{ $request->unit->unit_number ?? 'N/A' }}</td>
                            <td>{{ $request->unit->property->name ?? 'N/A' }}</td>
                            <td>{{ $request->requested_move_out_date?->format('d M Y') ?? 'N/A' }}</td>
                            <td>{{ $request->reason ?: '—' }}</td>
                            <td>KSh {{ number_format((float) $request->deposit_amount, 2) }}</td>
                            <td>
                                <span class="badge
                                    @if($request->status === 'pending') bg-warning text-dark
                                    @elseif($request->status === 'approved') bg-success
                                    @elseif($request->status === 'rejected') bg-danger
                                    @elseif($request->status === 'inspection_scheduled') bg-info text-dark
                                    @elseif($request->status === 'under_review') bg-primary
                                    @elseif($request->status === 'completed') bg-secondary
                                    @endif
                                ">
                                    {{ ucwords(str_replace('_', ' ', $request->status)) }}
                                </span>
                            </td>
                            @if ($isManagement)
                                <td>
                                    @if ($request->isPending())
                                        <form action="{{ route('move-out-requests.approve', $request->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Approve this move-out request?')">
                                                Approve
                                            </button>
                                        </form>
                                        <form action="{{ route('move-out-requests.reject', $request->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Reject this move-out request?')">
                                                Reject
                                            </button>
                                        </form>
                                    @elseif ($request->isApproved())
                                        <a href="{{ route('move-out-requests.process', $request->id) }}" class="btn btn-sm btn-primary">
                                            Process Deposit
                                        </a>
                                    @elseif ($request->isCompleted())
                                        <span class="badge bg-secondary">Completed</span>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                            @else
                                <td>
                                    @if ($request->owner_response_notes)
                                        <span class="small text-slate-700">{{ $request->owner_response_notes }}</span>
                                    @else
                                        <span class="text-muted small">Awaiting response</span>
                                    @endif

                                    @if ($request->isCompleted())
                                        <div class="small text-muted mt-1">
                                            Deposit returned: KSh {{ number_format((float) $request->deposit_return_amount, 2) }}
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
