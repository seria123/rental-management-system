@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="page-heading flex items-center justify-between gap-4">
        <div>
            <p class="text-sm font-medium text-indigo-600">Rent Collection</p>
            <h1 class="page-title">Rent Collection Overview</h1>
        </div>
    </div>

    <!-- Assigned Properties Summary -->
    @if ($properties->count() > 0)
        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($properties as $property)
                <div class="panel p-4 rounded-xl">
                    <p class="text-xs font-medium text-slate-500">{{ $property->name }}</p>
                    <h3 class="mt-1 text-lg font-semibold text-slate-900">
                        {{ $property->units()->count() }} Units
                    </h3>
                    <p class="mt-1 text-xs text-slate-500">
                        {{ $property->units()->where('status', 'occupied')->count() }} Occupied
                    </p>
                </div>
            @endforeach
        </div>
    @else
        <div class="panel p-6 rounded-2xl border border-amber-200 bg-amber-50 text-center">
            <div class="flex h-16 w-16 items-center justify-center rounded-full bg-amber-100 mx-auto mb-4 text-amber-600">
                @include('layouts.partials.icon', ['name' => 'building'])
            </div>
            <h3 class="text-lg font-semibold text-amber-900">No Assigned Properties</h3>
            <p class="text-sm text-amber-700 mt-1">You are not assigned to any properties yet. Contact your administrator.</p>
        </div>
    @endif

    <!-- Payments Table -->
    <div class="panel overflow-hidden">
        <div class="border-b border-slate-200 px-4 py-3 flex items-center justify-between">
            <h3 class="text-base font-semibold text-slate-900">Recent Payments</h3>
            <span class="text-sm text-slate-500">{{ $payments->total() }} total</span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-4 py-3 font-medium">Tenant</th>
                        <th class="px-4 py-3 font-medium">Unit</th>
                        <th class="px-4 py-3 font-medium">Property</th>
                        <th class="px-4 py-3 font-medium">Reference</th>
                        <th class="px-4 py-3 font-medium">Amount</th>
                        <th class="px-4 py-3 font-medium">Method</th>
                        <th class="px-4 py-3 font-medium">Date</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse ($payments as $payment)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-4">
                                <div class="font-semibold text-slate-900">{{ $payment->tenant?->name ?? 'Tenant' }}</div>
                                <div class="text-xs text-slate-500">{{ $payment->tenant?->phone ?? '' }}</div>
                            </td>
                            <td class="px-4 py-4 text-slate-600">{{ $payment->lease?->unit?->unit_number ?? 'N/A' }}</td>
                            <td class="px-4 py-4 text-slate-600">{{ $payment->lease?->unit?->property?->name ?? 'N/A' }}</td>
                            <td class="px-4 py-4 text-slate-600 font-mono text-xs">
                                {{ $payment->transaction_id ?? $payment->transaction_reference ?? 'N/A' }}
                            </td>
                            <td class="px-4 py-4 font-semibold text-slate-900">KSh {{ number_format($payment->amount, 2) }}</td>
                            <td class="px-4 py-4 text-slate-600">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-medium
                                    {{ $payment->payment_method === 'M-Pesa' ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-700' }}">
                                    {{ $payment->payment_method }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-slate-600">{{ $payment->payment_date?->format('d M Y') ?? 'N/A' }}</td>
                            <td class="px-4 py-4">
                                <span class="status-badge {{ $payment->status ?? 'pending' }}">
                                    {{ ucfirst($payment->status ?? 'pending') }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-10 text-center text-sm text-slate-500">
                                No payments recorded for your assigned properties yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($payments->hasPages())
            <div class="border-t border-slate-200 px-4 py-4">
                {{ $payments->links() }}
            </div>
        @endif
    </div>

    <!-- Summary Stats -->
    @if ($payments->count() > 0)
        <div class="grid gap-4 md:grid-cols-4">
            <div class="panel p-4 rounded-xl bg-emerald-50 border-emerald-100">
                <p class="text-xs font-medium text-emerald-700">Total Collected</p>
                <h3 class="mt-1 text-xl font-semibold text-emerald-900">
                    KSh {{ number_format($payments->where('status', 'completed')->sum('amount'), 2) }}
                </h3>
            </div>
            <div class="panel p-4 rounded-xl bg-blue-50 border-blue-100">
                <p class="text-xs font-medium text-blue-700">Completed Payments</p>
                <h3 class="mt-1 text-xl font-semibold text-blue-900">
                    {{ $payments->where('status', 'completed')->count() }}
                </h3>
            </div>
            <div class="panel p-4 rounded-xl bg-amber-50 border-amber-100">
                <p class="text-xs font-medium text-amber-700">Pending Payments</p>
                <h3 class="mt-1 text-xl font-semibold text-amber-900">
                    {{ $payments->where('status', 'pending')->count() }}
                </h3>
            </div>
            <div class="panel p-4 rounded-xl bg-rose-50 border-rose-100">
                <p class="text-xs font-medium text-rose-700">Failed Payments</p>
                <h3 class="mt-1 text-xl font-semibold text-rose-900">
                    {{ $payments->where('status', 'failed')->count() }}
                </h3>
            </div>
        </div>
    @endif
</div>
@endsection