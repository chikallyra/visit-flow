
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    {{-- <meta name="viewport" content="width=device-width, initial-scale=1.0"> --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Visit Flow') | Visit Flow</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

<div class="min-h-screen flex">

    @include('components.sidebar')

    <main class="flex-1 min-w-0 lg:ml-64">
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-5 lg:px-8">
            <div>
                <p class="text-sm text-slate-500">Workspace / @yield('breadcrumb', 'Dashboard')</p>
            </div>

            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-semibold text-slate-800">
                        {{ auth()->user()->name ?? 'Administrator' }}
                    </p>
                    <p class="text-xs text-slate-500">Field Operations</p>
                </div>
                <div class="w-9 h-9 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
            </div>
        </header>

        <div class="p-5 lg:p-8 max-w-[1600px] mx-auto">
        @if(session('success') || session('error'))
            <div id="session-toast-container"
                class="fixed top-5 right-5 z-50 flex flex-col gap-3 w-full max-w-sm pointer-events-none">

                @if(session('success'))
                    <div role="alert"
                        class="session-toast pointer-events-auto flex items-start justify-between gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 shadow-lg transition-all duration-300 translate-x-6 opacity-0">
                        <div class="text-sm font-medium leading-relaxed">
                            {{ session('success') }}
                        </div>
                        <button type="button"
                                aria-label="Close notification"
                                class="close-toast text-emerald-600 hover:text-emerald-900 font-bold text-base leading-none">
                            &times;
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div role="alert"
                        class="session-toast pointer-events-auto flex items-start justify-between gap-3 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 shadow-lg transition-all duration-300 translate-x-6 opacity-0">
                        <div class="text-sm font-medium leading-relaxed">
                            {{ session('error') }}
                        </div>
                        <button type="button"
                                aria-label="Close notification"
                                class="close-toast text-red-600 hover:text-red-900 font-bold text-base leading-none">
                            &times;
                        </button>
                    </div>
                @endif

            </div>
        @endif

        @yield('content')
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const toasts = document.querySelectorAll('.session-toast');
        if (!toasts.length) return;

        const dismissToast = (toast) => {
            if (!toast || toast.dataset.dismissed === 'true') return;
            toast.dataset.dismissed = 'true';

            toast.classList.remove('translate-x-0', 'opacity-100');
            toast.classList.add('translate-x-6', 'opacity-0');

            setTimeout(() => {
                toast.remove();
            }, 300);
        };

        toasts.forEach((toast) => {
            // Animasi slide-in masuk
            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    toast.classList.remove('translate-x-6', 'opacity-0');
                    toast.classList.add('translate-x-0', 'opacity-100');
                });
            });

            // Auto-dismiss setelah 4 detik
            const timer = setTimeout(() => dismissToast(toast), 4000);

            // Klik tombol close manual
            const closeBtn = toast.querySelector('.close-toast');
            if (closeBtn) {
                closeBtn.addEventListener('click', () => {
                    clearTimeout(timer);
                    dismissToast(toast);
                });
            }
        });
    });
    </script>

    </main>
</div>

</body>
</html>
