<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Rental Management System') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-100 text-slate-900" x-data="{ sidebarOpen: false, sidebarCollapsed: false }" x-init="sidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true'; $watch('sidebarCollapsed', val => localStorage.setItem('sidebarCollapsed', val))">
        <div class="dashboard-shell">
            <!-- Desktop sidebar -->
            <aside class="dashboard-sidebar" :class="{ 'collapsed': sidebarCollapsed }" aria-label="Main navigation">
                @include('layouts.navigation')
            </aside>

            <!-- Mobile sidebar overlay -->
            <div class="sidebar-overlay" :class="{ 'open': sidebarOpen }" @click="sidebarOpen = false" aria-hidden="true"></div>

            <!-- Mobile sidebar -->
            <aside class="dashboard-sidebar-mobile" :class="{ 'open': sidebarOpen, 'closed': !sidebarOpen }" x-show="sidebarOpen" x-transition:enter="transition-transform ease-in-out duration-300" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition-transform ease-in-out duration-300" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" @click.outside="sidebarOpen = false" aria-label="Mobile navigation">
                @include('layouts.navigation')
            </aside>

            <main class="dashboard-main">
                <header class="dashboard-header">
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <button type="button" class="mobile-menu-btn" @click="sidebarOpen = true" aria-label="Toggle navigation menu" aria-expanded="false">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </button>
                            <button type="button" class="sidebar-toggle-btn lg:flex hidden" @click="sidebarCollapsed = !sidebarCollapsed" :aria-label="sidebarCollapsed ? 'Expand sidebar' : 'Collapse sidebar'" aria-expanded="false">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <template x-if="!sidebarCollapsed">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
                                    </template>
                                    <template x-if="sidebarCollapsed">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 5l7 7-7 7M5 5l7 7-7 7" />
                                    </template>
                                </svg>
                            </button>
                        </div>
                        <div>
                            {{ $header ?? '' }}
                        </div>
                        <div class="hidden sm:flex items-center gap-3">
                            <span class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-600">
                                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                System healthy
                            </span>
                        </div>
                    </div>
                </header>

                <div class="dashboard-content">
                    @if (isset($errors) && $errors->any())
                        <div class="panel p-5 mb-6 border border-red-200 bg-red-50">
                            <ul class="list-disc list-inside text-sm text-red-800 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
{{-- Blade component content --}}
{{ $slot ?? '' }}

{{-- Traditional Blade section content --}}
@yield('content')
                </div>
            </main>
        </div>
    </body>
</html>
