@extends('layouts.app')

@section('title', 'Create Visit')
@section('breadcrumb', 'Create Visit')

@section('content')
<div class="max-w-3xl mx-auto">

    <div class="mb-7">
        <a href="/activities"
           class="text-sm text-slate-500 hover:text-indigo-600">
            ← Back to Visit Plans
        </a>

        <h2 class="text-2xl font-bold text-slate-900 mt-4">Create New Visit</h2>
        <p class="text-sm text-slate-500 mt-1">
            Schedule a new visit activity for your field team.
        </p>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-6 lg:p-8">

        <form action="/activities" method="POST" novalidate>
            @csrf

            <div class="mb-6">
                <h3 class="font-semibold text-slate-900">Visit Information</h3>
                <p class="text-xs text-slate-400 mt-1">
                    Fill in the required information below.
                </p>
            </div>

            <div class="space-y-5">

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Entity <span class="text-red-500">*</span>
                    </label>

                    <select name="entity_id" required
                        class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Select an entity</option>

                        @foreach($entities as $entity)
                            <option value="{{ $entity->id }}"
                                data-segment="{{ $entity->segment }}"
                                @selected(old('entity_id') == $entity->id)>
                                {{ $entity->name }} — {{ $entity->type }} ({{ $entity->region }})
                            </option>
                        @endforeach
                    </select>

                    @error('entity_id')
                        <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Segment <span class="text-red-500">*</span>
                        </label>

                        <select name="segment" id="segment" required
                            class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="">Select segment</option>
                            <option value="B2G" @selected(old('segment') == 'B2G')>B2G</option>
                            <option value="B2B" @selected(old('segment') == 'B2B')>B2B</option>
                        </select>

                        @error('segment')
                            <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Visit Date <span class="text-red-500">*</span>
                        </label>

                        <input type="date" name="date"
                            value="{{ old('date') }}"
                            required
                            class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">

                        @error('date')
                            <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Sales Name <span class="text-red-500">*</span>
                    </label>

                    <input type="text" name="sales_name"
                        value="{{ old('sales_name') }}"
                        placeholder="Enter sales representative name"
                        required
                        class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">

                    @error('sales_name')
                        <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="mt-8 pt-6 border-t border-slate-100 flex flex-col-reverse sm:flex-row justify-end gap-3">
                <a href="{{ route('visits.index') }}"
                    class="px-5 py-3 text-center text-sm font-medium text-slate-600 border border-slate-200 rounded-xl hover:bg-slate-50">
                    Cancel
                </a>

                <button type="submit"
                    class="px-6 py-3 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-sm">
                    Save Visit Plan
                </button>
            </div>

        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const entitySelect = document.querySelector('select[name="entity_id"]');
    const segmentSelect = document.getElementById('segment');

    if (entitySelect && segmentSelect) {
        entitySelect.addEventListener('change', function () {
            const selectedOption = this.options[this.selectedIndex];
            const segment = selectedOption?.dataset?.segment;

            if (segment) {
                segmentSelect.value = segment;
            }
        });
    }
});
</script>
@endsection
