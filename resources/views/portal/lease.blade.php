@extends('layouts.app')

@section('content')

<div class="w-full min-w-0 max-w-full space-y-4 overflow-hidden">

<!-- Page Header -->
<div class="flex flex-wrap items-center justify-between gap-3">
    <div class="min-w-0">
        <p class="text-xs font-medium text-indigo-600 uppercase tracking-wider">My Lease</p>
        <h1 class="text-xl font-bold text-slate-900">Lease Agreement</h1>
    </div>

    <a href="{{ route('portal.dashboard') }}"
        class="flex shrink-0 items-center gap-1.5 text-xs text-indigo-600 hover:underline">
        @include('layouts.partials.icon', ['name' => 'arrow-left'])
        Back
    </a>
</div>

@if (!$lease)
    <div class="panel p-4 rounded-xl border border-rose-200 bg-rose-50 text-center">
        <div class="flex h-14 w-14 items-center justify-center rounded-full bg-rose-100 mx-auto mb-3 text-rose-600">
            @include('layouts.partials.icon', ['name' => 'file-text'])
        </div>
        <h3 class="text-base font-semibold text-rose-900">No Active Lease</h3>
        <p class="text-xs text-rose-700 mt-1">You do not have an active lease agreement at this time.</p>
    </div>
@else

    <!-- Lease Overview -->
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-3">

        <div class="panel p-3 rounded-xl min-w-0">
            <p class="text-xs text-slate-500">Unit Number</p>
            <h3 class="text-lg font-bold text-slate-900 truncate">
                {{ $lease->unit->unit_number }}
            </h3>
        </div>

        <div class="panel p-3 rounded-xl min-w-0">
            <p class="text-xs text-slate-500">Property</p>
            <h3 class="text-base font-bold text-slate-900 truncate">
                {{ $lease->unit->property->name }}
            </h3>
        </div>

        <div class="panel p-3 rounded-xl min-w-0">
            <p class="text-xs text-slate-500">Monthly Rent</p>
            <h3 class="text-lg font-bold text-slate-900 truncate">
                KSh {{ number_format($lease->monthly_rent, 0) }}
            </h3>
        </div>

        <div class="panel p-3 rounded-xl min-w-0">
            <p class="text-xs text-slate-500 mb-1">Status</p>
            <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold
                {{ $lease->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                {{ ucfirst($lease->status) }}
            </span>
        </div>

    </div>

    <!-- Lease Details -->
    <div class="panel p-4 rounded-xl min-w-0">

        <h3 class="text-base font-semibold text-slate-900 mb-4">
            Lease Details
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-4">

            <div class="min-w-0">
                <p class="text-xs text-slate-500 uppercase tracking-wide">Tenant</p>
                <p class="text-sm font-semibold text-slate-900 truncate">{{ $tenant->name }}</p>
            </div>

            <div>
                <p class="text-xs text-slate-500 uppercase tracking-wide">Start Date</p>
                <p class="text-sm font-semibold text-slate-900">
                    {{ $lease->start_date->format('d M Y') }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500 uppercase tracking-wide">End Date</p>
                <p class="text-sm font-semibold text-slate-900">
                    {{ $lease->end_date->format('d M Y') }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500 uppercase tracking-wide">Deposit Amount</p>
                <p class="text-sm font-semibold text-slate-900">
                    KSh {{ number_format($lease->deposit_amount, 2) }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500 uppercase tracking-wide">Payment Due Day</p>
                <p class="text-sm font-semibold text-slate-900">
                    {{ $lease->payment_due_day }}th of every month
                </p>
            </div>

            @if ($lease->notes)
                <div class="sm:col-span-2 min-w-0">
                    <p class="text-xs text-slate-500 uppercase tracking-wide">Notes</p>
                    <p class="text-sm font-medium text-slate-900 break-words">
                        {{ $lease->notes }}
                    </p>
                </div>
            @endif

        </div>
    </div>

    <!-- Lease Agreement Document -->
    @if ($agreement)

        <div class="panel p-4 rounded-xl min-w-0">

            <h3 class="text-base font-semibold text-slate-900 mb-4">
                Lease Agreement Document
            </h3>

            <div class="flex flex-wrap items-center gap-3">

                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-100 text-blue-600">
                    @include('layouts.partials.icon', ['name' => 'file-text'])
                </div>

                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold text-slate-900 truncate">
                        {{ $agreement->original_filename }}
                    </p>
                    <p class="text-xs text-slate-500">Lease agreement document</p>
                </div>

                <a href="{{ route('portal.lease.download') }}"
                    class="flex shrink-0 items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-2 rounded-lg text-xs font-semibold">
                    @include('layouts.partials.icon', ['name' => 'download'])
                    Download
                </a>

            </div>

            <!-- Signing Status -->
            <div class="mt-4 p-3 rounded-lg bg-slate-50 border border-slate-200">

                <p class="text-xs text-slate-500 uppercase tracking-wide mb-3">
                    Signing Status
                </p>

                <div class="space-y-3">

                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs text-slate-600">Owner Signed</span>

                        <span class="flex items-center gap-1 text-xs font-semibold
                            {{ $agreement->owner_signed ? 'text-emerald-600' : 'text-rose-600' }}">
                            @include('layouts.partials.icon', ['name' => 'check'])
                            {{ $agreement->owner_signed ? 'Yes' : 'No' }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs text-slate-600">Tenant Signed</span>

                        <span class="flex items-center gap-1 text-xs font-semibold
                            {{ $agreement->tenant_signed ? 'text-emerald-600' : 'text-rose-600' }}">
                            @include('layouts.partials.icon', ['name' => 'check'])
                            {{ $agreement->tenant_signed ? 'Yes' : 'No' }}
                        </span>
                    </div>

                </div>
            </div>

        </div>

    @else

        <div class="panel p-4 rounded-xl border border-rose-200 bg-rose-50">

            <div class="flex items-center gap-2 mb-2">
                <div class="rounded-full bg-rose-100 p-2 text-rose-600">
                    @include('layouts.partials.icon', ['name' => 'alert-circle'])
                </div>

                <h3 class="text-sm font-semibold text-rose-900">
                    No Lease Agreement Uploaded
                </h3>
            </div>

            <p class="text-xs text-rose-700">
                Your lease agreement document has not been uploaded yet.
                Please contact property management.
            </p>

        </div>

    @endif

@endif

</div>
@endsection