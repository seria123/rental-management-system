@extends('layouts.app')

@section('content')
@php
    $backUrl = Auth::user()->hasAnyRole(['tenant'])
        ? route('move-in-requests.index')
        : route('tenants.show', $tenant->id);
@endphp
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Request Move-In</h2>
            <p class="text-muted mb-0">Submit your request to move into an available unit.</p>
        </div>
        <a href="{{ $backUrl }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i> Back
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form action="{{ route('tenants.move-in.store', $tenant->id) }}" method="POST">
                @csrf

                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Available Units:</strong> Select from vacant units. The property manager will review your request and notify you of approval.
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Available Units <span class="text-danger">*</span></label>
                        <select name="unit_id" class="form-select @error('unit_id') is-invalid @enderror" required>
                            <option value="">Select a unit...</option>
                            @foreach ($units as $unit)
                                <option value="{{ $unit->id }}">
                                    {{ $unit->unit_number }} — {{ $unit->property->name ?? 'No Property' }} (KSh {{ number_format($unit->monthly_rent, 2) }}/month)
                                </option>
                            @endforeach
                        </select>
                        @error('unit_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Intended Move-In Date <span class="text-danger">*</span></label>
                        <input type="date" name="requested_move_in_date" class="form-control @error('requested_move_in_date') is-invalid @enderror"
                               min="{{ now()->format('Y-m-d') }}" required>

                        @error('requested_move_in_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Can be today or a future date.</small>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Reason for Move-In</label>
                        <textarea name="reason" rows="3" class="form-control" placeholder="e.g. New job in area, closer to family, etc."></textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ $backUrl }}" class="btn btn-light px-4">Cancel</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-paper-plane me-2"></i> Submit Move-In Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection