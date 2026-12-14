
@extends('layouts.app')

@section('title', 'Visit Plans')
@section('breadcrumb', 'Visit Plans')

@section('content')

<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
    <div>
        <h2 class="text-2xl font-bold text-slate-900">Visit Plans</h2>
        <p class="text-sm text-slate-500 mt-1">
            Manage and monitor your field visit activities.
        </p>
    </div>

    <a href="{{ route('visits.create') }}"
       class="inline-flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-xl text-sm font-semibold transition shadow-sm">
        <span class="text-lg">＋</span>
        Create New Visit
    </a>
</div>

{{-- STATISTICS --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 mb-7">

    <div class="bg-white border border-slate-200 rounded-2xl p-5">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm text-slate-500">Total Visits</p>
                <h3 class="text-3xl font-bold mt-2 text-slate-900">
                    {{ $totalVisits ?? 0 }}
                </h3>
            </div>
            <div class="w-11 h-11 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center text-xl">▦</div>
        </div>
        <p class="text-xs text-slate-400 mt-4">All scheduled activities</p>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-5">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm text-slate-500">Visited</p>
                <h3 class="text-3xl font-bold mt-2 text-emerald-600">
                    {{ $visitedCount ?? 0 }}
                </h3>
            </div>
            <div class="w-11 h-11 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center text-xl">✓</div>
        </div>
        <p class="text-xs text-slate-400 mt-4">Completed visits</p>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-5">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm text-slate-500">Not Visited</p>
                <h3 class="text-3xl font-bold mt-2 text-amber-600">
                    {{ $notVisitedCount ?? 0 }}
                </h3>
            </div>
            <div class="w-11 h-11 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center text-xl">◷</div>
        </div>
        <p class="text-xs text-slate-400 mt-4">Pending visits</p>
    </div>

</div>

{{-- FILTERS --}}
<div class="bg-white border border-slate-200 rounded-2xl p-5 mb-6">

    <div class="flex items-center justify-between mb-5">
        <div>
            <h3 class="font-semibold text-slate-900">Filters</h3>
            <p class="text-xs text-slate-400 mt-1">Find specific visit activities</p>
        </div>
        <a href="{{ route('visits.index') }}"
           class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
            Reset filters
        </a>
    </div>

    <form action="{{ route('visits.index') }}" method="GET">
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-3">

            <div class="xl:col-span-1">
                <label class="block text-xs font-semibold text-slate-600 mb-2">
                    Search Entity
                </label>
                <input type="text" name="search"
                    value="{{ request('search') }}"
                    placeholder="Search entity name..."
                    class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-2">
                    Segment
                </label>
                <select name="segment"
                    class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm bg-white focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    <option value="">All Segments</option>
                    <option value="B2G" @selected(request('segment') == 'B2G')>B2G</option>
                    <option value="B2B" @selected(request('segment') == 'B2B')>B2B</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-2">
                    Status
                </label>
                <select name="status"
                    class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm bg-white focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    <option value="">All Status</option>
                    <option value="VISITED" @selected(request('status') == 'VISITED')>Visited</option>
                    <option value="NOT_VISITED" @selected(request('status') == 'NOT_VISITED')>Not Visited</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-2">
                    Start Date
                </label>
                <input type="date" name="from" value="{{ request('from') }}"
                    class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-2">
                    End Date
                </label>
                <input type="date" name="to" value="{{ request('to') }}"
                    class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            </div>

        </div>

        <div class="flex justify-end mt-4">
            <button type="submit"
                class="bg-slate-900 hover:bg-slate-700 text-white rounded-xl px-5 py-2.5 text-sm font-medium transition">
                Apply Filters
            </button>
        </div>
    </form>
</div>

{{-- VISIT TABLE --}}
<div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">

    <div class="px-5 py-5 flex items-center justify-between border-b border-slate-100">
        <div>
            <h3 class="font-semibold text-slate-900">Visit Activities</h3>
            <p class="text-xs text-slate-400 mt-1">
                {{ $visits->total() ?? 0 }} activities found
            </p>
        </div>
        <span class="text-xs bg-slate-100 text-slate-600 px-3 py-1.5 rounded-lg">
            Latest Activities
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-xs text-slate-500 uppercase tracking-wide">
                <tr>
                    <th class="px-6 py-4 font-semibold">Entity</th>
                    <th class="px-6 py-4 font-semibold">Segment</th>
                    <th class="px-6 py-4 font-semibold">Region</th>
                    <th class="px-6 py-4 font-semibold">Sales</th>
                    <th class="px-6 py-4 font-semibold">Visit Date</th>
                    <th class="px-6 py-4 font-semibold">Status</th>
                    <th class="px-6 py-4 font-semibold text-right">Action</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">

                @forelse($visits as $visit)
                <tr class="hover:bg-slate-50/70 transition">

                    <td class="px-6 py-4">
                        <div class="font-semibold text-sm text-slate-800">
                            {{ $visit->entity->name }}
                        </div>
                        <div class="text-xs text-slate-400 mt-1">
                            {{ $visit->entity->type }}
                        </div>
                    </td>

                    <td class="px-6 py-4">
                        <span class="px-2.5 py-1 rounded-md text-xs font-semibold
                            {{ $visit->segment === 'B2G' ? 'bg-blue-50 text-blue-700' : 'bg-violet-50 text-violet-700' }}">
                            {{ $visit->segment }}
                        </span>
                    </td>

                    <td class="px-6 py-4 text-sm text-slate-600">
                        {{ $visit->entity->region }}
                    </td>

                    <td class="px-6 py-4 text-sm text-slate-600">
                        {{ $visit->sales_name ?? '-' }}
                    </td>

                    <td class="px-6 py-4 text-sm text-slate-600 whitespace-nowrap">
                        {{ \Carbon\Carbon::parse($visit->visit_date)->format('d M Y') }}
                    </td>

                    <td class="px-6 py-4">
                        @if($visit->status === 'VISITED')
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 bg-emerald-50 px-3 py-1.5 rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Visited
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-amber-700 bg-amber-50 px-3 py-1.5 rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                Not Visited
                            </span>
                        @endif
                    </td>

                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('visits.show', $visit->id) }}"
                           class="text-indigo-600 hover:text-indigo-800 text-sm font-semibold">
                            Details →
                        </a>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-16 text-center">
                        <div class="text-4xl mb-3">⌕</div>
                        <h4 class="font-semibold text-slate-800">No visits found</h4>
                        <p class="text-sm text-slate-400 mt-1">
                            Try changing your search or filter criteria.
                        </p>
                        <a href="{{ route('visits.create') }}"
                           class="inline-block mt-4 text-sm text-indigo-600 font-semibold">
                            Create your first visit →
                        </a>
                    </td>
                </tr>
                @endforelse

            </tbody>
        </table>
    </div>

    @if($visits->hasPages())
        <div class="px-5 py-4 border-t border-slate-100">
            {{ $visits->links() }}
        </div>
    @endif

</div>

@endsection
