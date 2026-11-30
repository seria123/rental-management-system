@extends('layouts.app')

@section('content')
    @php
        $user = Auth::user();
        $homeUrl = match ($user->role) {
            \App\Models\User::ROLE_ADMIN => '/admin',
            \App\Models\User::ROLE_DEVELOPER => route('developer.dashboard'),
            \App\Models\User::ROLE_OWNER => route('owner.dashboard'),
            \App\Models\User::ROLE_AGENT => route('agent.dashboard'),
            \App\Models\User::ROLE_CARETAKER => route('caretaker.dashboard'),
            \App\Models\User::ROLE_TENANT => route('portal.dashboard'),
            default => route('dashboard'),
        };
        $isPending = $user->isPending();
    @endphp

    <div class="mx-auto max-w-3xl py-6">
        @if (! $isPending)
            <div class="panel rounded-2xl border border-emerald-200 bg-emerald-50 p-6">
                <h1 class="text-xl font-bold text-emerald-900">Your role has been assigned</h1>
                <p class="mt-1 text-sm text-emerald-800">
                    You now have access as <strong>{{ $user->roleLabel() }}</strong>.
                </p>
                <a href="{{ $homeUrl }}"
                    class="mt-4 inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 font-semibold text-white hover:bg-emerald-700">
                    Open my workspace
                </a>
            </div>
        @else
            <div class="panel rounded-2xl p-8">
                <div class="flex items-start gap-4">
                    <div class="flex h-14 w-14 items-center justify-center rounded-full bg-amber-100 text-amber-700">
                        @include('layouts.partials.icon', ['name' => 'alert'])
                    </div>
                    <div>
                        <p class="text-sm font-medium uppercase tracking-wider text-amber-600">Account Status</p>
                        <h1 class="text-2xl font-bold text-slate-900">Awaiting role assignment</h1>
                        <p class="mt-2 text-sm text-slate-600">
                            Your registration was received. An administrator will review your account and assign
                            the access role that matches your duties. You will be notified as soon as your role is set.
                        </p>
                    </div>
                </div>

                <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Name</p>
                        <p class="mt-1 font-semibold text-slate-900">{{ $user->name }}</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Email</p>
                        <p class="mt-1 font-semibold text-slate-900">{{ $user->email }}</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Current role</p>
                        <p class="mt-1 font-semibold text-amber-700">{{ $user->roleLabel() }}</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Requested role</p>
                        <p class="mt-1 font-semibold text-slate-900">{{ \App\Models\User::ROLE_LABELS[$user->requested_role] ?? $user->requested_role }}</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Registered</p>
                        <p class="mt-1 font-semibold text-slate-900">{{ $user->created_at?->format('d M Y, H:i') }}</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Email verified</p>
                        <p class="mt-1 font-semibold text-slate-900">
                            {{ $user->email_verified_at ? $user->email_verified_at->format('d M Y, H:i') : 'Not verified yet' }}
                        </p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Account status</p>
                        <p class="mt-1 font-semibold text-slate-900">{{ ucfirst($user->status) }}</p>
                    </div>
                </div>

                <p class="mt-6 text-sm text-slate-500">
                    If you believe your role should already have been assigned, contact the administrator or
                    open a support ticket.
                </p>
            </div>
        @endif
    </div>
@endsection
