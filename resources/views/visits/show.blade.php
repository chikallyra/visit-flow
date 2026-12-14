
@extends('layouts.app')

@section('title', 'Visit Detail')
@section('breadcrumb', 'Visit Detail')

@section('content')

<div class="max-w-4xl mx-auto">

    <a href="/activities"
       class="text-sm text-slate-500 hover:text-indigo-600">
        ← Back to Visit Plans
    </a>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mt-5 mb-7">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Visit Details</h2>
            <p class="text-sm text-slate-500 mt-1">
                Review and update visit information.
            </p>
        </div>

        @if($activity->status === 'VISITED')
            <span class="bg-emerald-50 text-emerald-700 px-4 py-2 rounded-full text-sm font-semibold">
                ● Visited
            </span>
        @else
            <span class="bg-amber-50 text-amber-700 px-4 py-2 rounded-full text-sm font-semibold">
                ● Not Visited
            </span>
        @endif
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">

        <div class="bg-[#172B4D] text-white p-6 lg:p-8">
            <p class="text-sm text-indigo-200">Entity Information</p>
            <h3 class="text-2xl font-bold mt-2">
                {{ $activity->entity->name }}
            </h3>
            <p class="text-sm text-slate-300 mt-2">
                {{ $activity->entity->type }} · {{ $activity->entity->region }}
            </p>
        </div>

        <div class="p-6 lg:p-8">
            <h4 class="font-semibold text-slate-900 mb-5">Visit Information</h4>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                <div>
                    <p class="text-xs text-slate-400 mb-2">Entity Segment</p>
                    <span class="text-sm font-semibold text-indigo-700 bg-indigo-50 px-3 py-1.5 rounded-lg">
                        {{ $activity->segment }}
                    </span>
                </div>

                <div>
                    <p class="text-xs text-slate-400 mb-2">Visit Date</p>
                    <p class="text-sm font-semibold text-slate-800">
                        {{ \Carbon\Carbon::parse($activity->visit_date)->format('d F Y') }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400 mb-2">Sales Representative</p>
                    <p class="text-sm font-semibold text-slate-800">
                        {{ $activity->sales_name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400 mb-2">Region</p>
                    <p class="text-sm font-semibold text-slate-800">
                        {{ $activity->entity->region }}
                    </p>
                </div>

            </div>

            <div class="border-t border-slate-100 my-8"></div>

            <h4 class="font-semibold text-slate-900 mb-2">Update Visit Result</h4>
            <p class="text-sm text-slate-500 mb-5">
                Update the current visit status based on the field activity.
            </p>

            <form action="/activities/{{ $activity->id }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="space-y-3">

                    <label class="flex items-center gap-3 p-4 border border-slate-200 rounded-xl cursor-pointer hover:bg-slate-50">
                        <input type="radio" name="status" value="NOT_VISITED"
                            class="accent-indigo-600"
                            @checked($activity->status === 'NOT_VISITED')>
                        <div>
                            <p class="text-sm font-semibold text-slate-800">Not Visited</p>
                            <p class="text-xs text-slate-400">Visit has not been completed.</p>
                        </div>
                    </label>

                    <label class="flex items-center gap-3 p-4 border border-slate-200 rounded-xl cursor-pointer hover:bg-slate-50">
                        <input type="radio" name="status" value="VISITED"
                            class="accent-indigo-600"
                            @checked($activity->status === 'VISITED')>
                        <div>
                            <p class="text-sm font-semibold text-slate-800">Visited</p>
                            <p class="text-xs text-slate-400">Visit has been successfully completed.</p>
                        </div>
                    </label>

                </div>

                @error('status')
                    <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                @enderror

                <div class="flex justify-end mt-6">
                    <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl text-sm font-semibold transition">
                        Save Changes
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection
