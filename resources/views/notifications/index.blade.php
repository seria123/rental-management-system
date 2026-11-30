@extends('layouts.app')

@section('content')
    @php
        $user = Auth::user();
        $canSend = $user->hasAnyRole(['admin', 'owner']);
        $isTenant = $user->hasAnyRole(['tenant']);
    @endphp

    <div class="space-y-6">
        <div class="page-heading flex items-center justify-between gap-4">
            <div>
                <p class="text-sm font-medium text-indigo-600">Communication</p>
                <h1 class="page-title">Notifications</h1>
            </div>

            @if ($canSend)
                <a href="{{ route('notifications.create') }}"
                    class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 font-semibold text-white hover:bg-indigo-700">
                    Send Notification
                </a>
            @endif
        </div>

        <div class="panel overflow-hidden">
            <div class="divide-y divide-slate-200">
                @forelse ($notifications as $notification)
                    @php
                        $linkUrl = null;
                        if ($notification->type === 'move_out' && $notification->related_id) {
                            $linkUrl = route('move-out-requests.index');
                        } elseif ($notification->type === 'payment' && $notification->related_id) {
                            $linkUrl = route('payments.index');
                        } elseif ($notification->type === 'maintenance' && $notification->related_id) {
                            $linkUrl = route('portal.maintenance.create');
                        }
                    @endphp
                    
                    <div class="flex items-start justify-between gap-4 px-4 py-4
                        {{ $linkUrl ? 'cursor-pointer hover:bg-slate-50' : '' }}"
                        {{ $linkUrl ? 'onclick="if (!event.target.closest(\'form\')) window.location.href=\'' . $linkUrl . '\'"' : '' }}>
                        <div>
                            <p class="text-sm font-semibold text-slate-900">{{ $notification->title }}</p>
                            <p class="mt-1 text-sm text-slate-600">{{ $notification->message }}</p>
                            <p class="mt-2 text-xs text-slate-500">
                                {{ $notification->channel }}
                                · {{ $notification->created_at?->format('d M Y H:i') }}
                                @if ($canSend && $notification->tenant)
                                    · To tenant: {{ $notification->tenant->name }}
                                @elseif ($canSend && $notification->user)
                                    · To user: {{ $notification->user->name }}
                                @endif
                            </p>
                        </div>

                        @if (! $notification->is_read && ($isTenant || $notification->user_id === $user->id))
                            <form method="POST" action="{{ route('notifications.read', $notification) }}" onclick="event.stopPropagation()">
                                @csrf
                                <button type="submit" class="rounded-lg bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-700">Mark read</button>
                            </form>
                        @endif
                    </div>
                @empty
                    <div class="px-4 py-8 text-center text-sm text-slate-500">No notifications yet.</div>
                @endforelse
            </div>

            <div class="border-t border-slate-200 px-4 py-3">
                {{ $notifications->links() }}
            </div>
        </div>
    </div>
@endsection
