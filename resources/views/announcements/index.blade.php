@extends('layouts.app')

@section('content')

@php
$user = Auth::user();
$canManageAnnouncements = $user->hasAnyRole(['admin', 'owner']);
$isTenant = $user->hasAnyRole(['tenant']);
@endphp

<div class="min-h-screen bg-slate-50 px-4 py-6 sm:px-6 lg:px-8">

<div class="max-w-7xl mx-auto space-y-7">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-indigo-600 mb-2">
                Communication Centre
            </p>

            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">
                Property Announcements
            </h1>

            <p class="text-sm text-slate-500 mt-2">
                Stay informed about property updates, maintenance and important notices.
            </p>
        </div>

        @if ($canManageAnnouncements)
            <a href="{{ route('announcements.create') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-semibold shadow-sm transition">
                @include('layouts.partials.icon', ['name' => 'bell'])
                Publish Announcement
            </a>
        @endif

    </div>

    {{-- SUMMARY --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <p class="text-sm text-slate-500 font-medium">Total Announcements</p>
            <h2 class="text-3xl font-extrabold text-slate-900 mt-2">
                {{ $announcements->total() }}
            </h2>
            <p class="text-xs text-slate-400 mt-1">Published notices</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <p class="text-sm text-slate-500 font-medium">Pinned Announcements</p>
            <h2 class="text-3xl font-extrabold text-amber-600 mt-2">
                {{ $announcements->where('is_pinned', true)->count() }}
            </h2>
            <p class="text-xs text-slate-400 mt-1">Important notices on this page</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <p class="text-sm text-slate-500 font-medium">Your Access</p>
            <h2 class="text-xl font-bold text-indigo-600 mt-3">
                {{ $canManageAnnouncements ? 'Management' : 'Resident' }}
            </h2>
            <p class="text-xs text-slate-400 mt-1">
                {{ $canManageAnnouncements ? 'You can manage announcements' : 'View property updates' }}
            </p>
        </div>

    </div>

    {{-- ANNOUNCEMENTS --}}
    @if ($announcements->count() > 0)

        <div class="space-y-5">

            @foreach ($announcements as $announcement)

                @php
                    $typeStyles = [
                        'maintenance' => [
                            'badge' => 'bg-amber-100 text-amber-800',
                            'border' => 'border-l-amber-500',
                            'icon' => 'bg-amber-100 text-amber-700',
                            'label' => 'Maintenance',
                        ],
                        'security' => [
                            'badge' => 'bg-rose-100 text-rose-800',
                            'border' => 'border-l-rose-500',
                            'icon' => 'bg-rose-100 text-rose-700',
                            'label' => 'Security',
                        ],
                    ];

                    $style = $typeStyles[$announcement->type] ?? [
                        'badge' => 'bg-indigo-100 text-indigo-800',
                        'border' => 'border-l-indigo-500',
                        'icon' => 'bg-indigo-100 text-indigo-700',
                        'label' => ucfirst($announcement->type),
                    ];
                @endphp

                <div class="bg-white rounded-2xl border border-slate-200 border-l-4 {{ $style['border'] }} shadow-sm hover:shadow-md transition overflow-hidden">

                    <div class="p-5 sm:p-7">

                        {{-- TOP SECTION --}}
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">

                            <div class="min-w-0 flex-1">

                                <div class="flex flex-wrap items-center gap-2 mb-3">

                                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $style['badge'] }}">
                                        {{ $style['label'] }}
                                    </span>

                                    @if ($announcement->is_pinned)
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                            @include('layouts.partials.icon', ['name' => 'pin'])
                                            Important
                                        </span>
                                    @endif

                                </div>

                                <h2 class="text-xl sm:text-2xl font-bold text-slate-900 break-words">
                                    {{ $announcement->title }}
                                </h2>

                            </div>

                            <div class="sm:text-right shrink-0">

                                <p class="text-sm font-semibold text-slate-700">
                                    {{ $announcement->created_at->format('d M Y') }}
                                </p>

                                <p class="text-xs text-slate-400 mt-1">
                                    {{ $announcement->created_at->format('h:i A') }}
                                </p>

                            </div>

                        </div>

                        {{-- DESCRIPTION --}}
                        <div class="mt-5">

                            <p class="text-sm sm:text-base text-slate-600 leading-7 whitespace-pre-line break-words">
                                {{ \Illuminate\Support\Str::limit($announcement->content, 250) }}
                            </p>

                            <a href="{{ route('announcements.show', $announcement) }}"
                               class="inline-flex items-center gap-2 mt-4 text-sm font-bold text-indigo-600 hover:text-indigo-800 transition">

                                Read Full Announcement

                                @include('layouts.partials.icon', ['name' => 'arrow-right'])

                            </a>

                        </div>

                        {{-- FOOTER INFORMATION --}}
                        <div class="mt-6 pt-5 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">

                            <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-slate-500">

                                <span>
                                    By:
                                    <strong class="text-slate-700">
                                        {{ $announcement->creator?->name ?? 'System' }}
                                    </strong>
                                </span>

                                <span>
                                    {{ ucfirst($announcement->target_type) }} audience
                                </span>

                                @if ($announcement->property)
                                    <span>
                                        {{ $announcement->property->name }}
                                    </span>
                                @endif

                                @if ($announcement->expires_at)
                                    <span class="text-amber-600 font-semibold">
                                        Expires: {{ $announcement->expires_at->format('d M Y') }}
                                    </span>
                                @endif

                            </div>

                            {{-- MANAGEMENT ACTIONS --}}
                            @if ($canManageAnnouncements)

                                <div class="flex items-center gap-2">

                                    <a href="{{ route('announcements.edit', $announcement) }}"
                                       class="px-4 py-2 rounded-lg bg-indigo-50 text-indigo-700 hover:bg-indigo-100 text-sm font-semibold transition">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('announcements.destroy', $announcement) }}"
                                          onsubmit="return confirm('Are you sure you want to delete this announcement?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="px-4 py-2 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 text-sm font-semibold transition">
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            @endif

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

        {{-- PAGINATION --}}
        <div class="mt-8">
            {{ $announcements->links() }}
        </div>

    @else

        {{-- EMPTY STATE --}}
        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center shadow-sm">

            <div class="w-20 h-20 rounded-2xl bg-indigo-50 flex items-center justify-center mx-auto mb-5 text-indigo-600">
                @include('layouts.partials.icon', ['name' => 'bell'])
            </div>

            <h3 class="text-xl font-bold text-slate-900">
                No Announcements Yet
            </h3>

            <p class="text-sm text-slate-500 max-w-md mx-auto mt-2 leading-6">
                @if ($isTenant)
                    There are currently no announcements available for you. Check back later for important property updates.
                @else
                    No announcements have been published yet. Start communicating important updates to your property community.
                @endif
            </p>

            @if ($canManageAnnouncements)

                <a href="{{ route('announcements.create') }}"
                   class="inline-flex items-center gap-2 mt-6 px-5 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-semibold transition">
                    Publish First Announcement
                </a>

            @endif

        </div>

    @endif

</div>

</div>

@endsection