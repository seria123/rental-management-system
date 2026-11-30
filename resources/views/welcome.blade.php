<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Ndiro Estates — modern rental property management for landlords, agents, caretakers, and tenants.">

        <title>{{ config('app.name', 'Ndiro Estates') }} &middot; Rental Property Management</title>

        <meta name="csrf-token" content="{{ csrf_token() }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            .hero-mesh {
                background:
                    radial-gradient(1200px 600px at 10% -10%, rgba(99, 102, 241, 0.35), transparent 60%),
                    radial-gradient(900px 500px at 100% 10%, rgba(139, 92, 246, 0.25), transparent 60%),
                    linear-gradient(180deg, #0b1022 0%, #131a36 100%);
            }
            .glass {
                background: rgba(255, 255, 255, 0.06);
                backdrop-filter: blur(14px);
                border: 1px solid rgba(255, 255, 255, 0.12);
            }
            .card {
                background: #ffffff;
                border: 1px solid #e5e7eb;
                box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 12px 32px rgba(15, 23, 42, 0.06);
            }
            .card:hover { transform: translateY(-4px); transition: transform .3s ease; }
            .grad-text {
                background: linear-gradient(90deg, #818cf8, #c084fc, #f472b6);
                -webkit-background-clip: text;
                background-clip: text;
                color: transparent;
            }
            .floaty { animation: float 6s ease-in-out infinite; }
            @keyframes float { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-12px); } }
            .reveal { opacity: 0; transform: translateY(24px); animation: reveal .8s ease forwards; }
            @keyframes reveal { to { opacity: 1; transform: translateY(0); } }
        </style>
    </head>
    <body class="font-sans antialiased bg-white text-slate-900">

        <!-- NAV -->
        <nav class="sticky top-0 z-50 border-b border-white/10 bg-[#0b1022]/80 backdrop-blur-md">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between">
                    <a href="/" class="flex items-center gap-2 text-white">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-500/20 text-indigo-300">
                            @include('layouts.partials.icon', ['name' => 'building'])
                        </span>
                        <span class="font-semibold tracking-tight">{{ config('app.name', 'Ndiro Estates') }}</span>
                    </a>
                    <div class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-300">
                        <a href="#features" class="hover:text-white transition">Features</a>
                        <a href="#roles" class="hover:text-white transition">Roles</a>
                        <a href="#workflow" class="hover:text-white transition">How it works</a>
                        <a href="#pricing" class="hover:text-white transition">Pricing</a>
                    </div>
                    <div class="flex items-center gap-3">
                        @guest
                            <a href="{{ route('login') }}" class="text-sm font-medium text-slate-300 hover:text-white hidden sm:inline">Log in</a>
                            <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-indigo-900/40 hover:bg-indigo-500 transition">Get started</a>
                        @else
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-indigo-900/40 hover:bg-indigo-500 transition">Dashboard</a>
                        @endguest
                    </div>
                </div>
            </div>
        </nav>

        <!-- HERO -->
        <header class="relative overflow-hidden hero-mesh text-white">
            <div class="absolute inset-0 opacity-30">
                <div class="absolute top-20 left-10 w-72 h-72 bg-indigo-500 rounded-full blur-[120px]"></div>
                <div class="absolute bottom-10 right-10 w-96 h-96 bg-purple-500 rounded-full blur-[140px]"></div>
            </div>
            <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-20 pb-28 lg:pt-28 lg:pb-36">
                <div class="grid gap-12 lg:grid-cols-2 lg:gap-16 items-center">
                    <div class="reveal">
                        <div class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1 text-xs font-medium text-indigo-200">
                            <span class="flex h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                            Trusted by landlords &amp; property teams
                        </div>
                        <h1 class="mt-6 text-4xl md:text-6xl font-extrabold leading-tight tracking-tight">
                            Manage your <span class="grad-text">rental portfolio</span> with clarity and confidence.
                        </h1>
                        <p class="mt-6 text-lg text-slate-300 leading-relaxed max-w-xl">
                            Collect rent, track maintenance, manage leases, and keep tenants, caretakers, and agents in sync — all from one beautiful dashboard built for modern property management.
                        </p>
                        <div class="mt-10 flex flex-col sm:flex-row gap-4">
                            @guest
                                <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-xl shadow-indigo-900/50 hover:bg-indigo-500 transition">
                                    Start free today
                                    <svg class="ml-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                </a>
                                <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-xl border border-white/20 bg-white/5 px-6 py-3 text-sm font-semibold text-white hover:bg-white/10 transition">
                                    Log in to your account
                                </a>
                            @else
                                <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-xl shadow-indigo-900/50 hover:bg-indigo-500 transition">Open dashboard</a>
                            @endguest
                        </div>
                        <div class="mt-10 flex items-center gap-6 text-sm text-slate-400">
                            <div class="flex -space-x-2">
                                <div class="h-9 w-9 rounded-full bg-indigo-400 border-2 border-[#0b1022]"></div>
                                <div class="h-9 w-9 rounded-full bg-purple-400 border-2 border-[#0b1022]"></div>
                                <div class="h-9 w-9 rounded-full bg-pink-400 border-2 border-[#0b1022]"></div>
                                <div class="h-9 w-9 rounded-full bg-emerald-400 border-2 border-[#0b1022]"></div>
                            </div>
                            <div>
                                <div class="font-semibold text-white">1,200+ properties</div>
                                <div class="text-xs">managed across the platform</div>
                            </div>
                        </div>
                    </div>

                    <!-- Dashboard mockup -->
                    <div class="reveal floaty hidden lg:block">
                        <div class="glass rounded-3xl p-6 shadow-2xl">
                            <div class="flex items-center justify-between mb-4">
                                <div class="text-sm font-medium text-white">Owner overview</div>
                                <div class="flex gap-1.5">
                                    <span class="h-2.5 w-2.5 rounded-full bg-rose-400"></span>
                                    <span class="h-2.5 w-2.5 rounded-full bg-amber-400"></span>
                                    <span class="h-2.5 w-2.5 rounded-full bg-emerald-400"></span>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div class="rounded-2xl bg-white/5 p-4 border border-white/10">
                                    <div class="text-xs text-slate-400">Properties</div>
                                    <div class="text-2xl font-bold text-white mt-1">12</div>
                                    <div class="text-xs text-emerald-400 mt-1">+2 this month</div>
                                </div>
                                <div class="rounded-2xl bg-white/5 p-4 border border-white/10">
                                    <div class="text-xs text-slate-400">Occupancy</div>
                                    <div class="text-2xl font-bold text-white mt-1">84%</div>
                                    <div class="mt-2 h-1.5 rounded-full bg-white/10 overflow-hidden">
                                        <div class="h-full w-[84%] bg-gradient-to-r from-indigo-400 to-purple-400"></div>
                                    </div>
                                </div>
                                <div class="rounded-2xl bg-white/5 p-4 border border-white/10">
                                    <div class="text-xs text-slate-400">Rent collected</div>
                                    <div class="text-2xl font-bold text-white mt-1">KES 412.5K</div>
                                    <div class="text-xs text-emerald-400 mt-1">+12% vs last month</div>
                                </div>
                                <div class="rounded-2xl bg-white/5 p-4 border border-white/10">
                                    <div class="text-xs text-slate-400">Open maintenance</div>
                                    <div class="text-2xl font-bold text-white mt-1">3</div>
                                    <div class="text-xs text-amber-400 mt-1">2 high priority</div>
                                </div>
                            </div>
                            <div class="mt-4 rounded-2xl bg-white/5 p-4 border border-white/10">
                                <div class="flex items-center justify-between text-xs text-slate-400 mb-3">
                                    <span>Monthly collection</span>
                                    <span>Last 6 months</span>
                                </div>
                                <div class="flex items-end gap-2 h-24">
                                    @foreach ([35, 52, 44, 68, 78, 92] as $h)
                                        <div class="flex-1 rounded-t-md bg-gradient-to-t from-indigo-500 to-purple-400" style="height: {{ $h }}%;"></div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <svg class="absolute bottom-0 w-full text-white" viewBox="0 0 1440 80" preserveAspectRatio="none">
                <path fill="currentColor" d="M0,40 C240,100 480,0 720,40 C960,80 1200,0 1440,40 L1440,80 L0,80 Z"></path>
            </svg>
        </header>

        <!-- FEATURES -->
        <section id="features" class="py-24 bg-white">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-16">
                    <span class="text-xs font-semibold uppercase tracking-widest text-indigo-600">Features</span>
                    <h2 class="mt-3 text-3xl md:text-4xl font-extrabold tracking-tight text-slate-900">Everything you need to run your rentals</h2>
                    <p class="mt-4 text-slate-600 text-lg">From rent collection to maintenance and tenant communication — every tool in one place.</p>
                </div>
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @php
                        $features = [
                            ['icon' => 'credit-card', 'title' => 'Rent collection', 'desc' => 'Record payments, track outstanding balances, issue receipts, and reconcile M-Pesa transactions instantly.'],
                            ['icon' => 'tool', 'title' => 'Maintenance requests', 'desc' => 'Tenants submit repair issues; caretakers and property managers track and resolve them with priorities.'],
                            ['icon' => 'file-text', 'title' => 'Lease management', 'desc' => 'Manage lease agreements, renewals, and move-out requests with full visibility and audit trails.'],
                            ['icon' => 'users', 'title' => 'Tenant directory', 'desc' => 'Keep tenant contact details, leases, and payment history organized per property and unit.'],
                            ['icon' => 'building', 'title' => 'Property &amp; units', 'desc' => 'Organize properties into units, track occupancy, and monitor vacancies at a glance.'],
                            ['icon' => 'bell', 'title' => 'Announcements', 'desc' => 'Send notices to tenants, owners, or caretakers and keep everyone informed in real time.'],
                        ];
                    @endphp
                    @foreach ($features as $f)
                        <div class="card rounded-3xl p-7 transition">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 mb-5">
                                @include('layouts.partials.icon', ['name' => $f['icon']])
                            </div>
                            <h3 class="text-lg font-semibold text-slate-900">{{ $f['title'] }}</h3>
                            <p class="mt-2 text-sm text-slate-500 leading-relaxed">{!! $f['desc'] !!}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- ROLES -->
        <section id="roles" class="py-24 bg-slate-50">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-16">
                    <span class="text-xs font-semibold uppercase tracking-widest text-indigo-600">Roles</span>
                    <h2 class="mt-3 text-3xl md:text-4xl font-extrabold tracking-tight text-slate-900">Built for every role on your team</h2>
                    <p class="mt-4 text-slate-600 text-lg">Role-based access means everyone sees exactly what they need — nothing more, nothing less.</p>
                </div>
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @php
                        $roles = [
                            ['title' => 'Landlord / Owner', 'desc' => 'Full oversight of properties, rent collection, and financial reports.', 'color' => 'bg-indigo-50 text-indigo-600'],
                            ['title' => 'Property Manager', 'desc' => 'Manage units, tenants, leases, payments, and maintenance across assigned properties.', 'color' => 'bg-purple-50 text-purple-600'],
                            ['title' => 'Caretaker', 'desc' => 'Handle maintenance requests and unit inspections for your assigned property.', 'color' => 'bg-emerald-50 text-emerald-600'],
                            ['title' => 'Agent', 'desc' => 'List vacant units, manage leases, and coordinate move-ins and move-outs.', 'color' => 'bg-sky-50 text-sky-600'],
                            ['title' => 'Tenant', 'desc' => 'Pay rent, view statements, submit maintenance requests, and read announcements.', 'color' => 'bg-amber-50 text-amber-600'],
                            ['title' => 'Accountant', 'desc' => 'Track payments, expenses, and reconcile finances with confidence.', 'color' => 'bg-rose-50 text-rose-600'],
                        ];
                    @endphp
                    @foreach ($roles as $r)
                        <div class="card rounded-3xl p-7 transition">
                            <div class="flex items-center gap-3 mb-3">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl {{ $r['color'] }}">
                                    @include('layouts.partials.icon', ['name' => 'user'])
                                </span>
                                <h3 class="text-lg font-semibold text-slate-900">{{ $r['title'] }}</h3>
                            </div>
                            <p class="text-sm text-slate-500 leading-relaxed">{{ $r['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- HOW IT WORKS -->
        <section id="workflow" class="py-24 bg-white">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-16">
                    <span class="text-xs font-semibold uppercase tracking-widest text-indigo-600">Workflow</span>
                    <h2 class="mt-3 text-3xl md:text-4xl font-extrabold tracking-tight text-slate-900">Up and running in three steps</h2>
                </div>
                <div class="grid gap-8 md:grid-cols-3">
                    @php
                        $steps = [
                            ['n' => '01', 'title' => 'Add your properties', 'desc' => 'Create properties, add units, and assign owners, managers, caretakers, and tenants.'],
                            ['n' => '02', 'title' => 'Configure your team', 'desc' => 'Invite users with the right role. Each gets a tailored dashboard and permissions.'],
                            ['n' => '03', 'title' => 'Run your rentals', 'desc' => 'Collect rent, track maintenance, send notices, and monitor performance — all in real time.'],
                        ];
                    @endphp
                    @foreach ($steps as $s)
                        <div class="relative">
                            <div class="text-6xl font-extrabold text-indigo-100">{{ $s['n'] }}</div>
                            <h3 class="mt-2 text-xl font-bold text-slate-900">{{ $s['title'] }}</h3>
                            <p class="mt-2 text-slate-600">{{ $s['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- PRICING -->
        <section id="pricing" class="py-24 bg-slate-50">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-16">
                    <span class="text-xs font-semibold uppercase tracking-widest text-indigo-600">Pricing</span>
                    <h2 class="mt-3 text-3xl md:text-4xl font-extrabold tracking-tight text-slate-900">Simple, transparent plans</h2>
                    <p class="mt-4 text-slate-600 text-lg">Start free, upgrade when you grow. No hidden fees.</p>
                </div>
                <div class="grid gap-6 md:grid-cols-3 max-w-5xl mx-auto">
                    @php
                        $plans = [
                            ['name' => 'Starter', 'price' => 'Free', 'desc' => 'For landlords with up to 5 units.', 'features' => ['Up to 5 units', 'Rent tracking', 'Tenant directory', 'Email support'], 'cta' => 'Get started', 'highlight' => false],
                            ['name' => 'Growth', 'price' => 'KES 2,500/mo', 'desc' => 'For growing portfolios up to 50 units.', 'features' => ['Up to 50 units', 'M-Pesa integration', 'Maintenance workflows', 'Priority support'], 'cta' => 'Start trial', 'highlight' => true],
                            ['name' => 'Enterprise', 'price' => 'Custom', 'desc' => 'For large property companies.', 'features' => ['Unlimited units', 'Custom roles', 'API access', 'Dedicated manager'], 'cta' => 'Contact sales', 'highlight' => false],
                        ];
                    @endphp
                    @foreach ($plans as $p)
                        <div class="card rounded-3xl p-8 transition {{ $p['highlight'] ? 'ring-2 ring-indigo-500 scale-105' : '' }}">
                            @if ($p['highlight'])
                                <span class="inline-flex items-center rounded-full bg-indigo-100 text-indigo-700 text-xs font-semibold px-3 py-1 mb-4">Most popular</span>
                            @endif
                            <h3 class="text-xl font-bold text-slate-900">{{ $p['name'] }}</h3>
                            <p class="mt-1 text-sm text-slate-500">{{ $p['desc'] }}</p>
                            <div class="mt-6 text-3xl font-extrabold text-slate-900">{{ $p['price'] }}</div>
                            <ul class="mt-6 space-y-3">
                                @foreach ($p['features'] as $feat)
                                    <li class="flex items-center gap-2 text-sm text-slate-600">
                                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                                            @include('layouts.partials.icon', ['name' => 'check'])
                                        </span>
                                        {{ $feat }}
                                    </li>
                                @endforeach
                            </ul>
                            <a href="{{ route('register') }}" class="mt-8 block w-full text-center rounded-xl {{ $p['highlight'] ? 'bg-indigo-600 text-white hover:bg-indigo-500' : 'border border-slate-200 text-slate-700 hover:bg-slate-50' }} px-4 py-2.5 text-sm font-semibold transition">
                                {{ $p['cta'] }}
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="py-24">
            <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
                <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 p-12 md:p-16 text-center text-white shadow-2xl">
                    <div class="absolute inset-0 opacity-20">
                        <div class="absolute top-0 left-1/4 w-72 h-72 bg-white rounded-full blur-[120px]"></div>
                    </div>
                    <div class="relative">
                        <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight">Ready to simplify your rentals?</h2>
                        <p class="mt-4 text-lg text-indigo-100 max-w-xl mx-auto">Join landlords and property teams managing their portfolios with Ndiro Estates today.</p>
                        <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
                            @guest
                                <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-xl bg-white text-indigo-600 px-6 py-3 text-sm font-semibold shadow-xl hover:bg-indigo-50 transition">Create free account</a>
                                <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-xl border border-white/30 bg-white/10 text-white px-6 py-3 text-sm font-semibold hover:bg-white/20 transition">Log in</a>
                            @else
                                <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center rounded-xl bg-white text-indigo-600 px-6 py-3 text-sm font-semibold shadow-xl hover:bg-indigo-50 transition">Go to dashboard</a>
                            @endguest
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FOOTER -->
        <footer class="border-t border-slate-200 bg-slate-900 text-slate-400">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12">
                <div class="grid gap-8 md:grid-cols-4">
                    <div>
                        <div class="flex items-center gap-2 text-white font-semibold">
                            @include('layouts.partials.icon', ['name' => 'building'])
                            {{ config('app.name', 'Ndiro Estates') }}
                        </div>
                        <p class="mt-3 text-sm">Rental property management made simple for landlords, agents, caretakers, and tenants.</p>
                    </div>
                    <div>
                        <h4 class="text-white font-semibold text-sm">Product</h4>
                        <ul class="mt-3 space-y-2 text-sm">
                            <li><a href="#features" class="hover:text-white transition">Features</a></li>
                            <li><a href="#pricing" class="hover:text-white transition">Pricing</a></li>
                            <li><a href="#roles" class="hover:text-white transition">Roles</a></li>
                            <li><a href="#workflow" class="hover:text-white transition">How it works</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-white font-semibold text-sm">Company</h4>
                        <ul class="mt-3 space-y-2 text-sm">
                            <li><a href="#" class="hover:text-white transition">About</a></li>
                            <li><a href="#" class="hover:text-white transition">Blog</a></li>
                            <li><a href="#" class="hover:text-white transition">Careers</a></li>
                            <li><a href="#" class="hover:text-white transition">Contact</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-white font-semibold text-sm">Legal</h4>
                        <ul class="mt-3 space-y-2 text-sm">
                            <li><a href="#" class="hover:text-white transition">Privacy</a></li>
                            <li><a href="#" class="hover:text-white transition">Terms</a></li>
                            <li><a href="#" class="hover:text-white transition">Security</a></li>
                        </ul>
                    </div>
                </div>
                <div class="mt-12 pt-6 border-t border-white/10 flex flex-col md:flex-row justify-between items-center gap-4 text-sm">
                    <p>&copy; {{ now()->year }} {{ config('app.name', 'Ndiro Estates') }}. All rights reserved.</p>
                    <p class="text-slate-500">Built with Laravel &amp; Tailwind CSS.</p>
                </div>
            </div>
        </footer>

    </body>
</html>
