@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-3xl py-4">
        <div class="panel rounded-2xl p-8">
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium uppercase tracking-wider text-indigo-600">Communication</p>
                    <h1 class="text-2xl font-bold text-slate-900">Send Notification</h1>
                </div>
                <a href="{{ route('notifications.index') }}" class="text-sm text-indigo-600 hover:underline">
                    Back to Notifications
                </a>
            </div>

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4">
                    <ul class="list-inside list-disc space-y-1 text-sm text-red-800">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('notifications.store') }}">
                @csrf

                <div class="mb-6">
                    <label class="mb-2 block font-semibold">Title</label>
                    <input type="text" name="title" value="{{ old('title') }}" required maxlength="255"
                        class="w-full rounded-xl border-gray-300 px-4 py-3">
                </div>

                <div class="mb-6">
                    <label class="mb-2 block font-semibold">Message</label>
                    <textarea name="message" rows="5" required maxlength="2000"
                        class="w-full rounded-xl border-gray-300 px-4 py-3">{{ old('message') }}</textarea>
                </div>

                <div class="mb-6 grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block font-semibold">Type</label>
                        <select name="type" class="w-full rounded-xl border-gray-300 px-4 py-3">
                            @foreach ([
                                'general' => 'General',
                                'announcement' => 'Announcement',
                                'rent_due' => 'Rent Due',
                                'payment_success' => 'Payment Successful',
                                'payment_failed' => 'Payment Failed',
                                'lease_expiry' => 'Lease Expiry',
                                'maintenance' => 'Maintenance',
                                'move_out' => 'Move-Out',
                                'support' => 'Support',
                            ] as $value => $label)
                                <option value="{{ $value }}" @selected(old('type', 'general') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block font-semibold">Channel</label>
                        <select name="channel" class="w-full rounded-xl border-gray-300 px-4 py-3">
                            <option value="in_app" @selected(old('channel', 'in_app') === 'in_app')>In-app</option>
                            <option value="email" @selected(old('channel') === 'email')>Email</option>
                            <option value="sms" @selected(old('channel') === 'sms')>SMS</option>
                        </select>
                    </div>
                </div>

                <div class="mb-6 grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block font-semibold">Send to User <span class="text-sm font-normal text-slate-500">(optional)</span></label>
                        <select name="user_id" class="w-full rounded-xl border-gray-300 px-4 py-3">
                            <option value="">No specific user</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>
                                    {{ $user->name }} ({{ $user->role }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block font-semibold">Send to Tenant <span class="text-sm font-normal text-slate-500">(optional)</span></label>
                        <select name="tenant_id" class="w-full rounded-xl border-gray-300 px-4 py-3">
                            <option value="">No specific tenant</option>
                            @foreach ($tenants as $tenant)
                                <option value="{{ $tenant->id }}" @selected(old('tenant_id') == $tenant->id)>
                                    {{ $tenant->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <p class="mb-6 text-sm text-slate-500">
                    Choose a user and/or tenant. Tenants receive notifications targeted at their tenant record.
                </p>

                <div class="flex gap-3">
                    <button type="submit"
                        class="flex-1 rounded-xl bg-indigo-600 px-6 py-3 font-semibold text-white hover:bg-indigo-700">
                        Send Notification
                    </button>
                    <a href="{{ route('notifications.index') }}"
                        class="flex-1 rounded-xl border border-slate-300 px-6 py-3 text-center text-slate-700 hover:bg-slate-50">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
