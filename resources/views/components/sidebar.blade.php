
<aside class="fixed left-0 top-0 bottom-0 w-64 bg-[#172B4D] text-white hidden lg:flex flex-col z-40">

    <div class="h-20 px-7 flex items-center gap-3 border-b border-white/10">
        <div class="w-10 h-10 bg-indigo-400 rounded-xl flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l5.553 2.776A1 1 0 0022 18.882V8.118a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
            </svg>
        </div>
        <div>
            <h1 class="font-bold text-lg tracking-wide">Visit Flow</h1>
            <p class="text-xs text-slate-300">Management System</p>
        </div>
    </div>

    <div class="px-5 py-6 flex-1">
        <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-widest mb-4">
            Main Menu
        </p>

        <nav class="space-y-2">
            <a href="{{ route('visits.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition
               {{ request()->routeIs('visits.index') ? 'bg-indigo-500 text-white' : 'text-slate-300 hover:bg-white/10' }}">
                <span>▦</span>
                Visit Plans
            </a>

            <a href="{{ route('visits.create') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition
               {{ request()->routeIs('visits.create') ? 'bg-indigo-500 text-white' : 'text-slate-300 hover:bg-white/10' }}">
                <span>＋</span>
                Create Visit
            </a>
        </nav>
    </div>

    <div class="p-5 border-t border-white/10">
        <div class="flex items-center gap-3 px-3">
            <div class="w-9 h-9 bg-white/10 rounded-full flex items-center justify-center">?</div>
            <div>
                <p class="text-sm font-medium">Visit Flow</p>
                <p class="text-xs text-slate-400">Version 1.0.0</p>
            </div>
        </div>
    </div>
</aside>
