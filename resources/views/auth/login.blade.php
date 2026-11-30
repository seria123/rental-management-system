<x-guest-layout :fullScreen="true">

    <div class="relative w-full min-h-screen bg-[#F8FAFC] overflow-hidden">

        {{-- =====================================================
             DESKTOP CONTAINER (1440 × 900 viewport)
             1200px × 720px, 90px top/bottom, 120px left/right
        ====================================================== --}}

        <div class="hidden lg:flex relative mx-auto my-[90px] w-full max-w-[1200px] min-h-[720px] max-h-[calc(100vh-180px)] bg-white rounded-[2rem] shadow-2xl border border-slate-100 overflow-hidden">

            {{-- LEFT: IMAGE SECTION (50%) --}}
            <div class="w-[600px] flex-shrink-0 relative overflow-hidden">

                <img
                    src="https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1600&q=90"
                    alt="Luxury Apartment"
                    class="absolute inset-0 w-full h-full object-cover object-center"
                    loading="lazy"
                />

                <div class="absolute inset-0 bg-[#172033]/85"></div>
                <div class="absolute inset-0 bg-gradient-to-br from-[#172033]/70 to-amber-900/30"></div>

                {{-- LEFT CONTENT OVERLAY --}}
                <div class="absolute inset-0 z-10 flex flex-col p-12 lg:p-16 text-white">

                    {{-- LOGO --}}
                    <div class="flex items-center gap-4 mb-16">
                        <img
                            src="{{ asset('images/logo-dark.svg') }}"
                            alt="Ndiro Estates"
                            class="h-10 w-auto"
                        />
                    </div>

                    {{-- HEADLINE --}}
                    <div class="flex-1 flex flex-col justify-center">
                        <h1 class="text-4xl xl:text-5xl font-extrabold leading-[1.1] tracking-tight mb-6">
                            Better Spaces.<br>
                            <span class="text-amber-400">Better Living.</span>
                        </h1>

                        <p class="text-lg xl:text-xl text-slate-300 leading-relaxed max-w-[420px]">
                            Ndiro Estates is a premium rental management platform built
                            for property owners and managers. Take control of your
                            properties, tenants, leases, and payments from one central
                            dashboard.
                        </p>
                    </div>

                    {{-- FOOTER --}}
                    <div class="flex justify-between items-center border-t border-white/20 pt-8">
                        <p class="text-sm text-slate-400">
                            &copy; {{ date('Y') }} Ndiro Estates.
                            All rights reserved.
                        </p>
                        <p class="text-sm text-amber-400 font-semibold tracking-wide uppercase">
                            Better Property Management
                        </p>
                    </div>

                </div>

            </div>

            {{-- RIGHT: LOGIN SECTION (50%) --}}
            <div class="w-[600px] flex items-center justify-center p-12 lg:p-20 bg-white overflow-y-auto">

                {{-- LOGIN FORM CARD (~440px width) --}}
                <div class="w-full max-w-[440px] space-y-10">

                    {{-- LOGO (desktop, inside form panel) --}}
                    <div class="flex items-center gap-4 mb-8">
                        <img
                            src="{{ asset('images/logo.svg') }}"
                            alt="Ndiro Estates"
                            class="h-10 w-auto"
                        />
                    </div>

                    {{-- HEADING --}}
                    <div class="text-center mb-2">
                        <span class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-amber-100 text-amber-700 text-xs font-extrabold uppercase tracking-widest mb-6">
                            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                            Welcome Back
                        </span>

                        <h2 class="text-3xl xl:text-4xl font-extrabold text-[#172033] leading-tight tracking-tight">
                            Sign in to your account
                        </h2>

                        <p class="mt-5 text-base text-slate-500 leading-relaxed max-w-[380px] mx-auto">
                            Welcome to Ndiro Estates. Enter your credentials below to
                            access your property management dashboard.
                        </p>
                    </div>

                    {{-- SESSION STATUS --}}
                    <div class="mb-4">
                        <x-auth-session-status :status="session('status')" />
                    </div>

                    {{-- LOGIN FORM --}}
                    <form method="POST" action="{{ route('login') }}" class="space-y-8">

                        @csrf

                        {{-- EMAIL --}}
                        <div class="space-y-3">
                            <label for="email" class="block text-base font-bold text-[#172033] tracking-tight">
                                Email Address
                            </label>

                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                    <svg class="w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M3 8l9 6 9-6M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 012-2V7a2 2 0 012-2z"/>
                                    </svg>
                                </div>

                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    placeholder="Enter your email address"
                                    class="w-full h-[56px] pl-12 pr-4 rounded-xl border border-slate-200 bg-white text-base text-[#172033] placeholder:text-slate-400 shadow-sm transition focus:border-amber-500 focus:ring-4 focus:ring-amber-500/15"
                                />
                            </div>

                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        {{-- PASSWORD --}}
                        <div class="space-y-3">
                            <label for="password" class="block text-base font-bold text-[#172033] tracking-tight">
                                Password
                            </label>

                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                    <svg class="w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <rect x="4" y="10" width="16" height="11" rx="2"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M8 10V7a4 4 0 018 0v3"/>
                                    </svg>
                                </div>

                                <input
                                    id="password"
                                    name="password"
                                    type="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Enter your password"
                                    class="w-full h-[56px] pl-12 pr-12 rounded-xl border border-slate-200 bg-white text-base text-[#172033] placeholder:text-slate-400 shadow-sm transition focus:border-amber-500 focus:ring-4 focus:ring-amber-500/15"
                                />

                                <button
                                    type="button"
                                    onclick="togglePassword('password')"
                                    class="absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400 hover:text-amber-600 transition"
                                    aria-label="Toggle password visibility"
                                >
                                    <svg id="eye-icon" xmlns="http://www.w3.org/2000/svg"
                                        class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                </button>
                            </div>

                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        {{-- REMEMBER ME & FORGOT PASSWORD --}}
                        <div class="flex items-center justify-between gap-4 pt-1">
                            <label class="inline-flex items-center gap-3 cursor-pointer select-none">
                                <input
                                    type="checkbox"
                                    name="remember"
                                    class="w-4 h-4 rounded border-slate-300 text-amber-600 focus:ring-amber-500"
                                />
                                <span class="text-sm text-slate-600 font-medium">
                                    Remember me
                                </span>
                            </label>

                            @if (Route::has('password.request'))
                                <a
                                    href="{{ route('password.request') }}"
                                    class="text-sm font-bold text-amber-600 hover:text-amber-700 transition"
                                >
                                    Forgot password?
                                </a>
                            @endif
                        </div>

                        {{-- SIGN IN BUTTON --}}
                        <button
                            type="submit"
                            class="w-full h-[56px] bg-green-600 hover:bg-green-700 text-white text-base font-bold rounded-xl shadow-xl transition duration-300 flex items-center justify-center gap-3 group"
                        >
                            Sign In
                            <svg class="w-5 h-5 transition-transform group-hover:translate-x-1"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </button>

                        {{-- REGISTER LINK --}}
                        <div class="pt-6 border-t border-slate-200 text-center">
                            <p class="text-sm text-slate-500 mb-3">
                                Don't have an account?
                            </p>

                            @if (Route::has('register'))
                                <a
                                    href="{{ route('register') }}"
                                    class="inline-flex items-center gap-2 text-sm font-bold text-amber-600 hover:text-amber-700 transition"
                                >
                                    Create a New Account
                                    <span class="text-xs">→</span>
                                </a>
                            @endif
                        </div>

                    </form>

                    {{-- SECURITY INFO --}}
                    <div class="mt-8 bg-[#F8FAFC] border border-slate-100 rounded-xl p-5">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 shrink-0 rounded-lg bg-green-50 flex items-center justify-center">
                                <svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M12 2l8 4v6c0 5-3.5 8-8 10-4.5-2-8-5-8-10V6l8-4z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M9 12l2 2 4-4"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-[#172033]">Secure Account Access</h3>
                                <p class="text-xs text-slate-500 leading-relaxed mt-1">
                                    Your account information is protected. Keep your login
                                    credentials private and always sign out on shared devices.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- FOOTER --}}
                    <div class="mt-6 text-center">
                        <p class="text-xs text-slate-400">
                            &copy; {{ date('Y') }} Ndiro Estates.
                            All rights reserved.
                        </p>
                    </div>

                </div>

            </div>

        </div>

        {{-- =====================================================
             MOBILE / TABLET CONTAINER (full width, stacked)
        ====================================================== --}}

        <div class="lg:hidden relative min-h-screen bg-[#F8FAFC] px-5 sm:px-8 py-12 overflow-y-auto">

            {{-- LOGO (mobile top) --}}
            <div class="flex items-center justify-center gap-4 mb-12">
                <img
                    src="{{ asset('images/logo.svg') }}"
                    alt="Ndiro Estates"
                    class="h-10 w-auto"
                />
            </div>

            {{-- LOGIN FORM CARD --}}
            <div class="max-w-[440px] mx-auto w-full space-y-8">

                {{-- HEADING --}}
                <div class="text-center">
                    <span class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-amber-100 text-amber-700 text-xs font-extrabold uppercase tracking-widest mb-6 mx-auto">
                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                        Welcome Back
                    </span>

                    <h2 class="text-3xl font-extrabold text-[#172033] leading-tight tracking-tight">
                        Sign in to your account
                    </h2>

                    <p class="mt-5 text-base text-slate-500 leading-relaxed max-w-[380px] mx-auto">
                        Welcome to Ndiro Estates. Enter your credentials below to
                        access your property management dashboard.
                    </p>
                </div>

                {{-- SESSION STATUS --}}
                <div class="mb-4">
                    <x-auth-session-status :status="session('status')" />
                </div>

                {{-- LOGIN FORM --}}
                <form method="POST" action="{{ route('login') }}" class="space-y-8">

                    @csrf

                    {{-- EMAIL --}}
                    <div class="space-y-3">
                        <label for="email" class="block text-base font-bold text-[#172033] tracking-tight">
                            Email Address
                        </label>

                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                <svg class="w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M3 8l9 6 9-6M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 012-2V7a2 2 0 012-2z"/>
                                </svg>
                            </div>

                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="Enter your email address"
                                class="w-full h-[56px] pl-12 pr-4 rounded-xl border border-slate-200 bg-white text-base text-[#172033] placeholder:text-slate-400 shadow-sm transition focus:border-amber-500 focus:ring-4 focus:ring-amber-500/15"
                            />
                        </div>

                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    {{-- PASSWORD --}}
                    <div class="space-y-3">
                        <label for="password" class="block text-base font-bold text-[#172033] tracking-tight">
                            Password
                        </label>

                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                <svg class="w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <rect x="4" y="10" width="16" height="11" rx="2"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M8 10V7a4 4 0 018 0v3"/>
                                </svg>
                            </div>

                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                autocomplete="current-password"
                                placeholder="Enter your password"
                                class="w-full h-[56px] pl-12 pr-12 rounded-xl border border-slate-200 bg-white text-base text-[#172033] placeholder:text-slate-400 shadow-sm transition focus:border-amber-500 focus:ring-4 focus:ring-amber-500/15"
                            />

                            <button
                                type="button"
                                onclick="togglePassword('password')"
                                class="absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400 hover:text-amber-600 transition"
                                aria-label="Toggle password visibility"
                            >
                                <svg id="eye-icon" xmlns="http://www.w3.org/2000/svg"
                                    class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>

                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    {{-- REMEMBER ME & FORGOT PASSWORD --}}
                    <div class="flex items-center justify-between gap-4 pt-1">
                        <label class="inline-flex items-center gap-3 cursor-pointer select-none">
                            <input
                                type="checkbox"
                                name="remember"
                                class="w-4 h-4 rounded border-slate-300 text-amber-600 focus:ring-amber-500"
                            />
                            <span class="text-sm text-slate-600 font-medium">
                                Remember me
                            </span>
                        </label>

                        @if (Route::has('password.request'))
                            <a
                                href="{{ route('password.request') }}"
                                class="text-sm font-bold text-amber-600 hover:text-amber-700 transition"
                            >
                                Forgot password?
                            </a>
                        @endif
                    </div>

                    {{-- SIGN IN BUTTON --}}
                    <button
                        type="submit"
                        class="w-full h-[56px] bg-green-600 hover:bg-green-700 text-white text-base font-bold rounded-xl shadow-xl transition duration-300 flex items-center justify-center gap-3 group"
                    >
                        Sign In
                        <svg class="w-5 h-5 transition-transform group-hover:translate-x-1"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </button>

                    {{-- REGISTER LINK --}}
                    <div class="pt-6 border-t border-slate-200 text-center">
                        <p class="text-sm text-slate-500 mb-3">
                            Don't have an account?
                        </p>

                        @if (Route::has('register'))
                            <a
                                href="{{ route('register') }}"
                                class="inline-flex items-center gap-2 text-sm font-bold text-amber-600 hover:text-amber-700 transition"
                            >
                                Create a New Account
                                <span class="text-xs">→</span>
                            </a>
                        @endif
                    </div>

                </form>

                {{-- FOOTER --}}
                <div class="mt-10 text-center">
                    <p class="text-xs text-slate-400">
                        &copy; {{ date('Y') }} Ndiro Estates.
                        All rights reserved.
                    </p>
                </div>

            </div>

        </div>

    </div>

    {{-- PASSWORD VISIBILITY TOGGLE --}}
    <script>
        function togglePassword(id) {
            const input = document.getElementById(id);
            const icon = document.getElementById('eye-icon');

            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 3l18 18M10.5 10.5a2 2 0 002.8 2.8"/>
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9.9 5.2A10.8 10.8 0 0112 5c6.25 0 9.75 7 9.75 7s-1.2 2.4-3.3 4"/>
                `;
            } else {
                input.type = 'password';
                icon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7z"/>
                    <circle cx="12" cy="12" r="3"/>
                `;
            }
        }
    </script>

</x-guest-layout>
