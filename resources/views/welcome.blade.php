<<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta name="description" content="Ndiro Estates - Professional property and rental management platform.">

    <title>{{ config('app.name', 'Ndiro Estates') }} | Smart Property Management</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
            scroll-behavior: smooth;
        }

        .hero-bg {
            background:
                radial-gradient(circle at 80% 20%, rgba(217, 167, 74, .15), transparent 30%),
                linear-gradient(135deg, #101827 0%, #172438 60%, #202e43 100%);
        }

        .gold-text {
            background: linear-gradient(120deg, #e8c477, #bd8c36);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .gold-button {
            background: linear-gradient(135deg, #dcb45f, #bd8b36);
            color: #172033;
            transition: all .25s ease;
        }

        .gold-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(189,139,54,.25);
        }

        .feature-card {
            transition: all .3s ease;
        }

        .feature-card:hover {
            transform: translateY(-6px);
            border-color: #d6ad5b;
            box-shadow: 0 18px 40px rgba(15,23,42,.08);
        }

        .dashboard-card {
            box-shadow: 0 30px 80px rgba(0,0,0,.25);
        }

        .section-label {
            color: #b78b43;
            letter-spacing: .15em;
        }
    </style>
</head>

<body class="bg-white text-slate-800 antialiased">

<!-- NAVIGATION -->
<nav class="sticky top-0 z-50 border-b border-slate-200 bg-white/95 backdrop-blur-xl">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">

        <div class="flex h-20 items-center justify-between">

            <!-- BRAND -->
            <a href="{{ url('/') }}" class="flex items-center gap-3">

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-slate-900 text-amber-400">
                    @include('layouts.partials.icon', ['name' => 'building'])
                </div>

                <div>
                    <h1 class="text-lg font-extrabold tracking-tight text-slate-900">
                        Ndiro <span class="text-amber-600">Estates</span>
                    </h1>
                    <p class="text-[10px] font-semibold uppercase tracking-[.2em] text-slate-400">
                        Property Management
                    </p>
                </div>
            </a>

            <!-- DESKTOP LINKS -->
            <div class="hidden items-center gap-8 text-sm font-semibold text-slate-600 md:flex">
                <a href="#features" class="hover:text-amber-600">Features</a>
                <a href="#solutions" class="hover:text-amber-600">Solutions</a>
                <a href="#roles" class="hover:text-amber-600">Who we serve</a>
                <a href="#about" class="hover:text-amber-600">About</a>
            </div>

            <!-- AUTH BUTTONS -->
            <div class="flex items-center gap-3">

                @guest
                    <a href="{{ route('login') }}"
                       class="hidden text-sm font-semibold text-slate-700 hover:text-amber-600 sm:block">
                        Sign in
                    </a>

                    <a href="{{ route('register') }}"
                       class="gold-button rounded-lg px-5 py-3 text-sm font-bold shadow-md">
                        Get started
                    </a>
                @else
                    <a href="{{ route('dashboard') }}"
                       class="gold-button rounded-lg px-5 py-3 text-sm font-bold">
                        Dashboard
                    </a>
                @endguest

            </div>

        </div>
    </div>
</nav>


<!-- HERO SECTION -->
<section class="hero-bg relative overflow-hidden">

    <div class="absolute -right-40 top-10 h-96 w-96 rounded-full border border-white/10"></div>
    <div class="absolute -right-20 top-32 h-72 w-72 rounded-full border border-white/10"></div>

    <div class="relative mx-auto grid max-w-7xl items-center gap-16 px-5 py-24 lg:grid-cols-2 lg:px-8 lg:py-32">

        <!-- HERO TEXT -->
        <div>

            <div class="mb-7 inline-flex items-center gap-2 rounded-full border border-amber-400/30 bg-amber-400/10 px-4 py-2 text-xs font-semibold text-amber-300">
                <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                SMARTER PROPERTY MANAGEMENT
            </div>

            <h1 class="max-w-2xl text-4xl font-extrabold leading-tight tracking-tight text-white sm:text-5xl lg:text-6xl">

                Manage Properties.
                <span class="gold-text">Simplify Rentals.</span>
                Grow With Confidence.

            </h1>

            <p class="mt-7 max-w-xl text-lg leading-8 text-slate-300">
                Take control of your property portfolio with one powerful platform.
                Manage tenants, collect rent, track maintenance, oversee leases
                and keep your entire property team connected.
            </p>

            <div class="mt-10 flex flex-col gap-4 sm:flex-row">

                @guest

                    <a href="{{ route('register') }}"
                       class="gold-button flex items-center justify-center gap-2 rounded-xl px-8 py-4 font-bold">
                        Get Started
                        <span>→</span>
                    </a>

                    <a href="{{ route('login') }}"
                       class="rounded-xl border border-white/20 px-8 py-4 text-center font-semibold text-white transition hover:bg-white/10">
                        Sign In
                    </a>

                @else

                    <a href="{{ route('dashboard') }}"
                       class="gold-button rounded-xl px-8 py-4 text-center font-bold">
                        Open Dashboard →
                    </a>

                @endguest

            </div>

            <div class="mt-12 flex flex-wrap gap-8 border-t border-white/10 pt-8">

                <div>
                    <p class="text-2xl font-bold text-white">All-in-One</p>
                    <p class="mt-1 text-xs text-slate-400">Property management</p>
                </div>

                <div>
                    <p class="text-2xl font-bold text-white">Secure</p>
                    <p class="mt-1 text-xs text-slate-400">Role-based access</p>
                </div>

                <div>
                    <p class="text-2xl font-bold text-white">Real-time</p>
                    <p class="mt-1 text-xs text-slate-400">Property updates</p>
                </div>

            </div>

        </div>


        <!-- DASHBOARD PREVIEW -->
        <div class="relative">

            <div class="dashboard-card overflow-hidden rounded-2xl border border-white/10 bg-white">

                <!-- DASHBOARD HEADER -->
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Management overview
                        </p>
                        <h3 class="mt-1 text-lg font-bold text-slate-900">
                            Property Dashboard
                        </h3>
                    </div>

                    <div class="rounded-lg bg-amber-50 px-3 py-2 text-xs font-bold text-amber-700">
                        LIVE OVERVIEW
                    </div>

                </div>


                <!-- STATISTICS -->
                <div class="grid grid-cols-2 gap-4 p-6">

                    <div class="rounded-xl border border-slate-100 bg-slate-50 p-5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-medium text-slate-500">Properties</span>
                            <span class="text-amber-600">◆</span>
                        </div>
                        <p class="mt-3 text-3xl font-extrabold text-slate-900">12</p>
                        <p class="mt-1 text-xs text-slate-400">Managed properties</p>
                    </div>

                    <div class="rounded-xl border border-slate-100 bg-slate-50 p-5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-medium text-slate-500">Occupancy</span>
                            <span class="text-emerald-600">●</span>
                        </div>
                        <p class="mt-3 text-3xl font-extrabold text-slate-900">84%</p>
                        <p class="mt-1 text-xs text-slate-400">Occupied units</p>
                    </div>

                </div>


                <!-- RENT COLLECTION -->
                <div class="px-6 pb-6">

                    <div class="rounded-xl bg-slate-900 p-6 text-white">

                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-slate-400">Monthly rent collection</p>
                                <h3 class="mt-2 text-3xl font-extrabold">
                                    KES 412,500
                                </h3>
                            </div>

                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-400/15 text-amber-400">
                                @include('layouts.partials.icon', ['name' => 'credit-card'])
                            </div>
                        </div>

                        <div class="mt-6 h-2 overflow-hidden rounded-full bg-white/10">
                            <div class="h-full w-[78%] rounded-full bg-amber-400"></div>
                        </div>

                        <div class="mt-3 flex justify-between text-xs text-slate-400">
                            <span>Collection progress</span>
                            <span>78%</span>
                        </div>

                    </div>

                </div>


                <!-- DASHBOARD ACTIVITIES -->
                <div class="border-t border-slate-100 px-6 py-5">

                    <p class="mb-4 text-sm font-bold text-slate-800">
                        Platform capabilities
                    </p>

                    <div class="space-y-4">

                        @foreach ([
                            ['Rent collection', 'Manage tenant payments', 'credit-card'],
                            ['Maintenance', 'Track repair requests', 'tool'],
                            ['Lease management', 'Manage agreements and renewals', 'file-text'],
                        ] as $item)

                            <div class="flex items-center gap-3">

                                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-amber-50 text-amber-700">
                                    @include('layouts.partials.icon', ['name' => $item[2]])
                                </div>

                                <div>
                                    <p class="text-sm font-semibold text-slate-800">
                                        {{ $item[0] }}
                                    </p>
                                    <p class="text-xs text-slate-400">
                                        {{ $item[1] }}
                                    </p>
                                </div>

                                <span class="ml-auto text-emerald-600">✓</span>

                            </div>

                        @endforeach

                    </div>

                </div>

            </div>

            <p class="mt-4 text-center text-xs text-slate-400">
                Illustrative dashboard preview
            </p>

        </div>

    </div>
</section>


<!-- TRUST / VALUE STRIP -->
<section class="border-b border-slate-100 bg-white py-10">

    <div class="mx-auto grid max-w-7xl gap-8 px-5 text-center sm:grid-cols-3 lg:px-8">

        <div>
            <p class="font-bold text-slate-900">Centralized Management</p>
            <p class="mt-1 text-sm text-slate-500">Everything in one platform</p>
        </div>

        <div>
            <p class="font-bold text-slate-900">Financial Visibility</p>
            <p class="mt-1 text-sm text-slate-500">Monitor rent and expenses</p>
        </div>

        <div>
            <p class="font-bold text-slate-900">Connected Teams</p>
            <p class="mt-1 text-sm text-slate-500">Keep everyone informed</p>
        </div>

    </div>

</section>


<!-- FEATURES -->
<section id="features" class="bg-slate-50 py-24">

    <div class="mx-auto max-w-7xl px-5 lg:px-8">

        <div class="mx-auto mb-16 max-w-2xl text-center">

            <p class="section-label text-xs font-extrabold uppercase">
                Powerful Features
            </p>

            <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                Everything Your Properties Need
            </h2>

            <p class="mt-5 leading-7 text-slate-500">
                From the first tenant registration to monthly rent collection,
                Ndiro Estates brings your entire property operation together.
            </p>

        </div>


        @php
            $features = [
                [
                    'icon' => 'building',
                    'title' => 'Property Management',
                    'desc' => 'Manage multiple properties, units, occupancy, vacancies and property information from one central location.'
                ],
                [
                    'icon' => 'credit-card',
                    'title' => 'Rent Collection',
                    'desc' => 'Track rent payments, outstanding balances, receipts and payment records. Support convenient M-Pesa payments.'
                ],
                [
                    'icon' => 'users',
                    'title' => 'Tenant Management',
                    'desc' => 'Maintain tenant profiles, contact information, rental history and occupancy records.'
                ],
                [
                    'icon' => 'file-text',
                    'title' => 'Lease Management',
                    'desc' => 'Organize lease agreements, monitor renewals and manage move-in and move-out processes.'
                ],
                [
                    'icon' => 'tool',
                    'title' => 'Maintenance Management',
                    'desc' => 'Receive repair requests, assign maintenance tasks and monitor their progress until resolution.'
                ],
                [
                    'icon' => 'bell',
                    'title' => 'Communication',
                    'desc' => 'Publish announcements, send notifications and keep tenants and property teams updated.'
                ],
            ];
        @endphp


        <div class="grid gap-7 md:grid-cols-2 lg:grid-cols-3">

            @foreach ($features as $feature)

                <div class="feature-card rounded-2xl border border-slate-200 bg-white p-8">

                    <div class="mb-6 flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-50 text-amber-700">
                        @include('layouts.partials.icon', ['name' => $feature['icon']])
                    </div>

                    <h3 class="text-lg font-bold text-slate-900">
                        {{ $feature['title'] }}
                    </h3>

                    <p class="mt-3 text-sm leading-7 text-slate-500">
                        {{ $feature['desc'] }}
                    </p>

                    <div class="mt-6 h-1 w-12 rounded-full bg-amber-400"></div>

                </div>

            @endforeach

        </div>

    </div>

</section>


<!-- SOLUTIONS -->
<section id="solutions" class="bg-white py-24">

    <div class="mx-auto max-w-7xl px-5 lg:px-8">

        <div class="grid items-center gap-16 lg:grid-cols-2">

            <div>

                <p class="section-label text-xs font-extrabold uppercase">
                    A Smarter Way to Work
                </p>

                <h2 class="mt-4 text-3xl font-extrabold leading-tight text-slate-900 sm:text-4xl">
                    Less paperwork.
                    <span class="text-amber-600">More control.</span>
                    Better management.
                </h2>

                <p class="mt-6 leading-8 text-slate-500">
                    Running rental properties involves many moving parts.
                    Ndiro Estates gives your team the tools to coordinate
                    daily operations without losing track of important details.
                </p>

                <div class="mt-9 space-y-6">

                    @foreach ([
                        ['Centralized records', 'Keep property, tenant and lease information organized.'],
                        ['Transparent operations', 'Track payments, expenses and maintenance activities.'],
                        ['Better communication', 'Keep tenants, owners and property teams connected.'],
                        ['Convenient payments', 'Support digital rent collection through M-Pesa.'],
                    ] as $item)

                        <div class="flex items-start gap-4">

                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-amber-100 text-amber-700">
                                ✓
                            </div>

                            <div>
                                <h3 class="font-bold text-slate-900">
                                    {{ $item[0] }}
                                </h3>

                                <p class="mt-1 text-sm leading-6 text-slate-500">
                                    {{ $item[1] }}
                                </p>
                            </div>

                        </div>

                    @endforeach

                </div>

            </div>


            <!-- VISUAL PANEL -->
            <div class="rounded-3xl bg-slate-900 p-8 text-white sm:p-12">

                <p class="text-xs font-bold uppercase tracking-[.2em] text-amber-400">
                    Your Property Command Center
                </p>

                <h3 class="mt-5 text-3xl font-extrabold leading-tight">
                    Your entire rental operation, under control.
                </h3>

                <p class="mt-5 leading-7 text-slate-400">
                    Access the information you need to make informed property
                    management decisions.
                </p>

                <div class="mt-10 grid grid-cols-2 gap-4">

                    @foreach ([
                        ['01', 'Properties'],
                        ['02', 'Tenants'],
                        ['03', 'Payments'],
                        ['04', 'Maintenance'],
                        ['05', 'Leases'],
                        ['06', 'Reports'],
                    ] as $item)

                        <div class="rounded-xl border border-white/10 bg-white/5 p-5">

                            <p class="text-xs font-bold text-amber-400">
                                {{ $item[0] }}
                            </p>

                            <p class="mt-3 font-semibold text-white">
                                {{ $item[1] }}
                            </p>

                        </div>

                    @endforeach

                </div>

            </div>

        </div>

    </div>

</section>


<!-- ROLES -->
<section id="roles" class="bg-slate-50 py-24">

    <div class="mx-auto max-w-7xl px-5 lg:px-8">

        <div class="mx-auto mb-16 max-w-2xl text-center">

            <p class="section-label text-xs font-extrabold uppercase">
                Designed for Your Team
            </p>

            <h2 class="mt-4 text-3xl font-extrabold text-slate-900 sm:text-4xl">
                One Platform. Different Roles.
            </h2>

            <p class="mt-5 text-slate-500">
                Each user gets access to the tools and information relevant
                to their responsibilities.
            </p>

        </div>


        @php
            $roles = [
                [
                    'icon' => 'briefcase',
                    'title' => 'Property Owners',
                    'desc' => 'Oversee properties, monitor rental income, review expenses and track overall property performance.'
                ],
                [
                    'icon' => 'users',
                    'title' => 'Property Managers',
                    'desc' => 'Coordinate tenants, units, payments, leases and daily property operations.'
                ],
                [
                    'icon' => 'tool',
                    'title' => 'Caretakers',
                    'desc' => 'Manage assigned maintenance requests, inspections and property activities.'
                ],
                [
                    'icon' => 'file-text',
                    'title' => 'Agents',
                    'desc' => 'Coordinate vacant units, prospective tenants, property listings and rental agreements.'
                ],
                [
                    'icon' => 'user',
                    'title' => 'Tenants',
                    'desc' => 'Access rental information, pay rent, view payment records and submit maintenance requests.'
                ],
            ];
        @endphp


        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">

            @foreach ($roles as $role)

                <div class="rounded-2xl border border-slate-200 bg-white p-7 transition hover:-translate-y-1 hover:shadow-xl">

                    <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-slate-900 text-amber-400">
                        @include('layouts.partials.icon', ['name' => $role['icon']])
                    </div>

                    <h3 class="text-lg font-bold text-slate-900">
                        {{ $role['title'] }}
                    </h3>

                    <p class="mt-3 text-sm leading-7 text-slate-500">
                        {{ $role['desc'] }}
                    </p>

                </div>

            @endforeach

        </div>

    </div>

</section>


<!-- ABOUT / CTA -->
<section id="about" class="bg-white py-24">

    <div class="mx-auto max-w-7xl px-5 lg:px-8">

        <div class="relative overflow-hidden rounded-3xl bg-slate-900 px-8 py-16 text-center sm:px-16">

            <div class="absolute -right-20 -top-20 h-72 w-72 rounded-full bg-amber-400/10 blur-3xl"></div>

            <div class="relative">

                <p class="text-xs font-extrabold uppercase tracking-[.2em] text-amber-400">
                    Ndiro Estates
                </p>

                <h2 class="mx-auto mt-5 max-w-3xl text-3xl font-extrabold leading-tight text-white sm:text-5xl">
                    Ready to transform the way you manage your properties?
                </h2>

                <p class="mx-auto mt-6 max-w-2xl leading-8 text-slate-400">
                    Bring your properties, tenants and management activities
                    together. Get started with a smarter approach to rental
                    property management.
                </p>

                <div class="mt-10 flex flex-col justify-center gap-4 sm:flex-row">

                    @guest

                        <a href="{{ route('register') }}"
                           class="gold-button rounded-xl px-9 py-4 font-bold">
                            Create Your Account →
                        </a>

                        <a href="{{ route('login') }}"
                           class="rounded-xl border border-white/20 px-9 py-4 font-semibold text-white hover:bg-white/10">
                            Sign In
                        </a>

                    @else

                        <a href="{{ route('dashboard') }}"
                           class="gold-button rounded-xl px-9 py-4 font-bold">
                            Go to Dashboard →
                        </a>

                    @endguest

                </div>

            </div>

        </div>

    </div>

</section>


<!-- FOOTER -->
<footer class="bg-[#101827] text-slate-400">

    <div class="mx-auto max-w-7xl px-5 py-16 lg:px-8">

        <div class="grid gap-12 md:grid-cols-3">

            <!-- BRAND -->
            <div>

                <div class="flex items-center gap-3">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-400 text-slate-900">
                        @include('layouts.partials.icon', ['name' => 'building'])
                    </div>

                    <div>
                        <h3 class="font-extrabold text-white">
                            Ndiro <span class="text-amber-400">Estates</span>
                        </h3>

                        <p class="text-[10px] uppercase tracking-widest">
                            Property Management
                        </p>
                    </div>

                </div>

                <p class="mt-6 max-w-sm text-sm leading-7">
                    A smarter approach to rental property management.
                    Simplifying operations and connecting property teams.
                </p>

            </div>


            <!-- QUICK LINKS -->
            <div>

                <h4 class="mb-6 font-bold text-white">Quick Links</h4>

                <div class="space-y-4 text-sm">

                    <a href="#features" class="block hover:text-amber-400">Features</a>
                    <a href="#solutions" class="block hover:text-amber-400">Solutions</a>
                    <a href="#roles" class="block hover:text-amber-400">User Roles</a>
                    <a href="#about" class="block hover:text-amber-400">Get Started</a>

                </div>

            </div>


            <!-- ACCOUNT -->
            <div>

                <h4 class="mb-6 font-bold text-white">Your Account</h4>

                <div class="space-y-4 text-sm">

                    @guest

                        <a href="{{ route('login') }}" class="block hover:text-amber-400">
                            Sign In
                        </a>

                        <a href="{{ route('register') }}" class="block hover:text-amber-400">
                            Create Account
                        </a>

                    @else

                        <a href="{{ route('dashboard') }}" class="block hover:text-amber-400">
                            Dashboard
                        </a>

                    @endguest

                </div>

            </div>

        </div>


        <div class="mt-14 flex flex-col justify-between gap-4 border-t border-white/10 pt-8 text-xs sm:flex-row">

            <p>
                &copy; {{ now()->year }} Ndiro Estates. All rights reserved.
            </p>

            <p>
                Professional Rental Property Management
            </p>

        </div>

    </div>

</footer>

</body>
</html>