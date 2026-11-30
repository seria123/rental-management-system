@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-slate-50 py-8 px-4 sm:px-6 lg:px-8">

    <div class="max-w-5xl mx-auto">

        {{-- Back Navigation --}}
        <div class="mb-6">
            <a href="{{ route('announcements.index') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 hover:text-indigo-600 transition">
                @include('layouts.partials.icon', ['name' => 'arrow-left'])
                Back to Announcements
            </a>
        </div>

        {{-- Announcement Card --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

            {{-- Header --}}
            <div class="p-6 sm:p-8 border-b border-slate-100">

                <div class="flex flex-wrap items-center gap-2 mb-4">

                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold
                        {{ $announcement->type === 'maintenance'
                            ? 'bg-amber-100 text-amber-700'
                            : ($announcement->type === 'security'
                                ? 'bg-rose-100 text-rose-700'
                                : 'bg-indigo-100 text-indigo-700') }}">
                        {{ ucfirst($announcement->type) }}
                    </span>

                    @if ($announcement->is_pinned)
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-indigo-100 text-indigo-700">
                            @include('layouts.partials.icon', ['name' => 'pin'])
                            Pinned Announcement
                        </span>
                    @endif

                </div>

                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 leading-tight break-words">
                    {{ $announcement->title }}
                </h1>

                <div class="flex flex-wrap items-center gap-x-5 gap-y-2 mt-5 text-sm text-slate-500">

                    <span>
                        Published by:
                        <strong class="text-slate-700">
                            {{ $announcement->creator?->name ?? 'System' }}
                        </strong>
                    </span>

                    <span>
                        {{ $announcement->created_at->format('d M Y, h:i A') }}
                    </span>

                </div>

            </div>

            {{-- Announcement Content --}}
            <div class="p-6 sm:p-8 lg:p-10">

                <div class="max-w-none w-full text-slate-700 text-base sm:text-lg leading-8 whitespace-pre-wrap break-words overflow-wrap-anywhere">
                    {{ $announcement->content }}
                </div>

            </div>

            {{-- Expiration Notice --}}
            @if ($announcement->expires_at)

                <div class="mx-6 sm:mx-8 mb-8 p-4 rounded-xl bg-amber-50 border border-amber-200">

                    <div class="flex items-center gap-3">

                        <div class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center text-amber-700">
                            @include('layouts.partials.icon', ['name' => 'calendar'])
                        </div>

                        <div>
                            <p class="text-sm font-bold text-amber-900">
                                Announcement Expiration
                            </p>

                            <p class="text-sm text-amber-700">
                                This announcement expires on
                                <strong>{{ $announcement->expires_at->format('d M Y') }}</strong>.
                            </p>
                        </div>

                    </div>

                </div>

            @endif

        </div>

        {{-- Footer --}}
        <div class="mt-5 text-center text-sm text-slate-400">
            End of announcement
        </div>

    </div>

</div>

@endsection