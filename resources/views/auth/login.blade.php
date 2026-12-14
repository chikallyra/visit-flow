
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sign In | Visit Flow</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 antialiased">

<div class="min-h-screen flex">

    {{-- LEFT PANEL --}}
    <div class="hidden lg:flex lg:w-1/2 bg-[#172B4D] relative overflow-hidden flex-col justify-between p-12 xl:p-16">

        {{-- Decorative shapes --}}
        <div class="absolute -top-32 -right-20 w-96 h-96 rounded-full border border-white/10"></div>
        <div class="absolute -bottom-40 -left-20 w-96 h-96 rounded-full border border-white/10"></div>
        <div class="absolute top-1/3 right-0 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl"></div>

        {{-- Logo --}}
        <div class="relative z-10 flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl bg-indigo-400 flex items-center justify-center text-white">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l5.553 2.776A1 1 0 0022 18.882V8.118a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                </svg>
            </div>

            <div>
                <h1 class="text-white font-bold text-xl">Visit Flow</h1>
                <p class="text-indigo-200 text-xs">Field Visit Management</p>
            </div>
        </div>

        {{-- Hero Content --}}
        <div class="relative z-10 max-w-lg">

            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 text-indigo-100 text-xs mb-7">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                VISIT MANAGEMENT SYSTEM
            </div>

            <h2 class="text-4xl xl:text-5xl font-bold text-white leading-tight">
                Manage your visits.
                <span class="text-indigo-300">Stay connected.</span>
            </h2>

            <p class="text-slate-300 leading-relaxed mt-6 text-base">
                Keep track of your field activities, manage visit schedules,
                and monitor every interaction in one simple workspace.
            </p>

            {{-- Feature cards --}}
            <div class="mt-10 space-y-4">

                <div class="flex items-center gap-4 bg-white/5 border border-white/10 rounded-xl p-4">
                    <div class="w-11 h-11 rounded-lg bg-indigo-400/20 flex items-center justify-center text-indigo-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-white font-semibold text-sm">Visit Scheduling</p>
                        <p class="text-slate-400 text-xs mt-1">Organize your field visit plans.</p>
                    </div>
                </div>

                <div class="flex items-center gap-4 bg-white/5 border border-white/10 rounded-xl p-4">
                    <div class="w-11 h-11 rounded-lg bg-indigo-400/20 flex items-center justify-center text-indigo-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 3c-2.755 0-5.29.93-7.312 2.484A11.955 11.955 0 003 12c0 4.97 3.582 9.105 8.294 9.876a12.04 12.04 0 001.412.124c4.97 0 9.105-3.582 9.876-8.294"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-white font-semibold text-sm">Activity Monitoring</p>
                        <p class="text-slate-400 text-xs mt-1">Monitor visit progress in real time.</p>
                    </div>
                </div>

            </div>
        </div>

        <div class="relative z-10 text-xs text-slate-400">
            © {{ date('Y') }} Visit Flow. All rights reserved.
        </div>

    </div>

    {{-- RIGHT PANEL --}}
    <div class="flex-1 flex items-center justify-center p-6 sm:p-10">

        <div class="w-full max-w-md">

            {{-- Mobile Logo --}}
            <div class="lg:hidden flex items-center justify-center gap-3 mb-12">
                <div class="w-10 h-10 rounded-xl bg-indigo-600 flex items-center justify-center text-white">
                    <span class="text-xl">⌖</span>
                </div>
                <span class="text-xl font-bold text-slate-900">Visit Flow</span>
            </div>

            <div class="mb-9">
                <p class="text-sm font-semibold text-indigo-600 mb-3">
                    WELCOME BACK
                </p>

                <h2 class="text-3xl font-bold text-slate-900">
                    Sign in to your account
                </h2>

                <p class="text-sm text-slate-500 mt-3">
                    Enter your credentials to access your workspace.
                </p>
            </div>

            {{-- Session Error --}}
            @if($errors->any())
                <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- Login Form --}}
            <form action="{{ route('login') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email') }}"
                        placeholder="name@example.com"
                        autocomplete="email"
                        required
                        autofocus
                        class="w-full px-4 py-3.5 rounded-xl border border-slate-200 text-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 @error('email') border-red-400 @enderror"
                    >

                    @error('email')
                        <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label for="password" class="text-sm font-semibold text-slate-700">
                            Password
                        </label>
                    </div>

                    <div class="relative">
                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                            class="w-full px-4 py-3.5 pr-12 rounded-xl border border-slate-200 text-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                        >

                        <button type="button"
                            onclick="togglePassword()"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-indigo-600">
                            <svg id="eyeIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>

                    @error('password')
                        <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center">
                    <input type="checkbox" name="remember" id="remember"
                        class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">

                    <label for="remember" class="ml-2 text-sm text-slate-600">
                        Remember me
                    </label>
                </div>

                <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3.5 rounded-xl text-sm transition shadow-lg shadow-indigo-600/20">
                    Sign In
                    <span class="ml-1">→</span>
                </button>

            </form>

            <div class="mt-9 pt-6 border-t border-slate-100 text-center">
                <p class="text-xs text-slate-400">
                    Secure access to Visit Flow workspace.
                </p>
            </div>

        </div>
    </div>

</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');

        password.type = password.type === 'password'
            ? 'text'
            : 'password';
    }
</script>

</body>
</html>
