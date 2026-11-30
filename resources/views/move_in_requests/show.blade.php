@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Move-In Request Details</h2>
            <p class="text-muted mb-0">Tenant: {{ $moveInRequest->tenant->name }}</p>
        </div>
        <a href="{{ route('move-in-requests.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i> Back to List
        </a>
    </div>

    <div class="row g-4">
        <!-- Request Info -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0">Request Information</h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Unit</label>
                            <p class="fw-semibold mb-0">{{ $moveInRequest->unit->unit_number ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Property</label>
                            <p class="fw-semibold mb-0">{{ $moveInRequest->unit->property->name ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Requested Move-In Date</label>
                            <p class="fw-semibold mb-0">{{ $moveInRequest->requested_move_in_date?->format('d M Y') ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Monthly Rent</label>
                            <p class="fw-semibold mb-0">KSh {{ number_format((float) $moveInRequest->unit->monthly_rent ?? 0, 2) }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Deposit Amount</label>
                            <p class="fw-semibold mb-0">KSh {{ number_format((float) $moveInRequest->unit->deposit_amount ?? 0, 2) }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Status</label>
                            <p class="fw-semibold mb-0">
                                <span class="badge
                                    @if($moveInRequest->status === 'pending') bg-warning text-dark
                                    @elseif($moveInRequest->status === 'approved') bg-success
                                    @elseif($moveInRequest->status === 'rejected') bg-danger
                                    @elseif($moveInRequest->status === 'completed') bg-secondary
                                    @endif
                                ">
                                    {{ ucwords(str_replace('_', ' ', $moveInRequest->status)) }}
                                </span>
                            </p>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-muted small">Reason</label>
                            <p class="mb-0">{{ $moveInRequest->reason ?: '—' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tenant Info -->
            <div class="card border-0 shadow-sm rounded-4 mt-4">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0">Tenant Information</h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Name</label>
                            <p class="fw-semibold mb-0">{{ $moveInRequest->tenant->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Phone</label>
                            <p class="fw-semibold mb-0">{{ $moveInRequest->tenant->phone ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Email</label>
                            <p class="fw-semibold mb-0">{{ $moveInRequest->tenant->email ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">ID Number</label>
                            <p class="fw-semibold mb-0">{{ $moveInRequest->tenant->id_number ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions & Notes -->
        <div class="col-lg-4">
            <!-- Status Actions -->
            @if ($moveInRequest->isPending() && (Auth::user()->canManageMoveOuts() || Auth::user()->hasAnyRole(['caretaker'])))
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-0">
                        <h5 class="mb-0">Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <form action="{{ route('move-in-requests.approve', $moveInRequest->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success" onclick="return confirm('Approve this move-in request? This will activate the lease and mark the unit as occupied.')">
                                    <i class="fas fa-check me-2"></i> Approve Move-In
                                </button>
                            </form>
                            <form action="{{ route('move-in-requests.reject', $moveInRequest->id) }}" method="POST">
                                @csrf
                                <div class="mb-2">
                                    <textarea name="rejection_reason" class="form-control" rows="2" placeholder="Rejection reason (required)" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Reject this move-in request?')">
                                    <i class="fas fa-times me-2"></i> Reject Move-In
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @elseif ($moveInRequest->isApproved() && (Auth::user()->canManageMoveOuts() || Auth::user()->hasAnyRole(['caretaker'])))
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-0">
                        <h5 class="mb-0">Actions</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('move-in-requests.complete', $moveInRequest->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Actual Move-In Date</label>
                                <input type="date" name="actual_move_in_date" class="form-control" value="{{ now()->format('Y-m-d') }}" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100" onclick="return confirm('Mark move-in as completed?')">
                                <i class="fas fa-check-double me-2"></i> Mark Move-In Completed
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            <!-- Manager Notes -->
            @if ($moveInRequest->notes || $moveInRequest->rejection_reason)
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-0">
                        <h5 class="mb-0">{{ $moveInRequest->rejection_reason ? 'Rejection Reason' : 'Manager Notes' }}</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">{{ $moveInRequest->rejection_reason ?? $moveInRequest->notes }}</p>
                    </div>
                </div>
            @endif

            <!-- Completion Info -->
            @if ($moveInRequest->isCompleted())
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-0">
                        <h5 class="mb-0">Completion Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-6">
                                <label class="form-label text-muted small">Actual Move-In Date</label>
                                <p class="fw-semibold mb-0">{{ $moveInRequest->actual_move_in_date?->format('d M Y') ?? 'N/A' }}</p>
                            </div>
                            <div class="col-6">
                                <label class="form-label text-muted small">Approved By</label>
                                <p class="fw-semibold mb-0">{{ $moveInRequest->approver->name ?? 'N/A' }}</p>
                            </div>
                            <div class="col-6">
                                <label class="form-label text-muted small">Approved At</label>
                                <p class="fw-semibold mb-0">{{ $moveInRequest->approved_at?->format('d M Y') ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Timeline -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0">Timeline</h5>
                </div>
                <div class="card-body">
                    <ul class="timeline timeline-sm mb-0">
                        <li class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="fw-semibold mb-1">Request Submitted</h6>
                                <p class="text-muted small mb-0">{{ $moveInRequest->created_at->format('d M Y H:i') }}</p>
                            </div>
                        </li>
                        @if ($moveInRequest->approved_at)
                            <li class="timeline-item">
                                <div class="timeline-marker bg-success"></div>
                                <div class="timeline-content">
                                    <h6 class="fw-semibold mb-1">Request Approved</h6>
                                    <p class="text-muted small mb-0">{{ $moveInRequest->approved_at->format('d M Y H:i') }}</p>
                                    <small class="text-muted">By {{ $moveInRequest->approver->name ?? 'Manager' }}</small>
                                </div>
                            </li>
                        @endif
                        @if ($moveInRequest->rejection_reason)
                            <li class="timeline-item">
                                <div class="timeline-marker bg-danger"></div>
                                <div class="timeline-content">
                                    <h6 class="fw-semibold mb-1">Request Rejected</h6>
                                    <p class="text-muted small mb-0">{{ $moveInRequest->updated_at->format('d M Y H:i') }}</p>
                                </div>
                            </li>
                        @endif
                        @if ($moveInRequest->isCompleted() && $moveInRequest->actual_move_in_date)
                            <li class="timeline-item">
                                <div class="timeline-marker bg-secondary"></div>
                                <div class="timeline-content">
                                    <h6 class="fw-semibold mb-1">Move-In Completed</h6>
                                    <p class="text-muted small mb-0">{{ $moveInRequest->actual_move_in_date->format('d M Y') }}</p>
                                </div>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection