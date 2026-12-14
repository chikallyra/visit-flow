<?php

namespace App\Http\Controllers;

use App\Models\Activities;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ActivitiesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //     $query = Activities::with('entity');

    //     $query->when(request('search'), function ($q, $search) {
    //         $q->whereHas('entity', function ($entity) use ($search) {
    //             $entity->where('name', 'like', "%{$search}%");
    //         });
    //     });

    //     $query->when(request('segment'), fn ($q, $value) =>
    //         $q->where('segment', $value)
    //     );

    //     $query->when(request('status'), fn ($q, $value) =>
    //         $q->where('status', $value)
    //     );

    //     $query->when(request('from'), fn ($q, $value) =>
    //         $q->whereDate('visit_date', '>=', $value)
    //     );

    //     $query->when(request('to'), fn ($q, $value) =>
    //         $q->whereDate('visit_date', '<=', $value)
    //     );

    //     $visits = $query->latest('visit_date')
    //         ->paginate(10)
    //         ->withQueryString();

    //     $totalVisits = Activities::count();
    //     $notVisitedCount = Activities::where('status', 'NOT_VISITED')->count();
    //     $visitedCount = Activities::where('status', 'VISITED')->count();

    //     return view('visits.index', compact('visits', 'totalVisits', 'notVisitedCount', 'visitedCount'));
    // }

    // public function store(Request $request){
    // $validated = $request->validate([
    //     'entity_id'  => ['required', 'exists:entities,id'],
    //     'segment'    => ['required'],
    //     'date'       => ['required'],
    //     'sales_name' => ['required', 'min:3'],
    // ]);

    // try {
    //     $activityId = DB::transaction(function () use ($validated) {
    //         $now = now();

    //         $salesId = DB::table('sales')->insertGetId([
    //             'name'       => $validated['sales_name'],
    //             'created_at' => $now,
    //             'updated_at' => $now,
    //         ]);

    //         $newActivity = [
    //             'sales_id'   => $salesId,
    //             'entity_id'  => $validated['entity_id'],
    //             'segment'    => $validated['segment'],
    //             'visit_date' => $validated['date'],
    //             'created_at' => $now,
    //             'updated_at' => $now,
    //         ];

    //         return DB::table('activities')->insertGetId($newActivity);
    //     });

    //     return redirect()->route('visits.index')->with('success', 'Data berhasil di simpan');
    // } catch (\Throwable $e) {
    //     return response()->json([
    //         'message' => 'Gagal menyimpan data',
    //         'error'   => $e->getMessage(),
    //     ], 500);
    // }
    // }

    // /**
    //  * Display the specified resource.
    //  */
    // public function show($visit)
    // {
    //     $activity = Activities::with('entity', 'sales')->findOrFail($visit);
    //     return view('visits.show', compact('activity'));
    // }

    // /**
    //  * Update the specified resource in storage.
    //  */
    // public function update(Request $request, $visit)
    // {
    //     $validated = $request->validate([
    //         'status' => ['required'],
    //     ]);

    //     try {
    //         $activity = Activities::findOrFail($visit);

    //         $activity->update([
    //             'status' => $validated['status'],
    //         ]);

    //         return redirect()
    //             ->route('visits.index')
    //             ->with('success', 'Status visit berhasil diperbarui.');
    //     } catch (\Throwable $e) {
    //         return back()
    //             ->withInput()
    //             ->with('error', 'Gagal memperbarui status visit.'. $e->getMessage());
    //     }
    // }

    public function index()
{
    $query = Activities::with('entity');

    $query->when(request('search'), function ($q, $search) {
        $q->whereHas('entity', function ($entity) use ($search) {
            $entity->where('name', 'like', "%{$search}%");
        });
    });

    $query->when(request('segment'), fn ($q, $value) =>
        $q->where('segment', $value)
    );

    $query->when(request('status'), fn ($q, $value) =>
        $q->where('status', $value)
    );

    $query->when(request('from'), fn ($q, $value) =>
        $q->whereDate('visit_date', '>=', $value)
    );

    $query->when(request('to'), fn ($q, $value) =>
        $q->whereDate('visit_date', '<=', $value)
    );

    $visits = $query->latest('visit_date')
        ->paginate(10)
        ->withQueryString();

    return response()->json([
        'data' => $visits->items(),
        'meta' => [
            'total_visits'      => Activities::count(),
            'not_visited_count' => Activities::where('status', 'NOT_VISITED')->count(),
            'visited_count'     => Activities::where('status', 'VISITED')->count(),
            'current_page'      => $visits->currentPage(),
            'last_page'         => $visits->lastPage(),
            'per_page'          => $visits->perPage(),
            'total'             => $visits->total(),
        ],
    ]);
}

    public function show($visit){
        $activity = Activities::with('entity', 'sales')->findOrFail($visit);
        return view('visits.show', compact('activity'));
    }

    public function store(Request $request){
    $validated = $request->validate([
        'entity_id'  => ['required', 'exists:entities,id'],
        'segment'    => ['required'],
        'date'       => ['required', 'date'],
        'sales_name' => ['required', 'min:3'],
    ]);

    try {
        $activity = DB::transaction(function () use ($validated) {
            $now = now();

            $salesId = DB::table('sales')->insertGetId([
                'name'       => $validated['sales_name'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $activityId = DB::table('activities')->insertGetId([
                'sales_id'   => $salesId,
                'entity_id'  => $validated['entity_id'],
                'segment'    => $validated['segment'],
                'visit_date' => $validated['date'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            return Activities::with('entity', 'sales')
                ->findOrFail($activityId);
        });

        return response()->json([
            'message' => 'Data berhasil disimpan.',
            'data' => $activity,
        ], 201);

    } catch (\Throwable $e) {
        report($e);

        return response()->json([
            'message' => 'Gagal menyimpan data.',
        ], 500);
    }
    }

    public function update(Request $request, $visit){
    $validated = $request->validate([
        'status' => ['required', 'in:VISITED,NOT_VISITED'],
    ]);

    $activity = Activities::findOrFail($visit);

    $activity->update([
        'status' => $validated['status'],
    ]);

    return response()->json([
        'message' => 'Status visit berhasil diperbarui.',
        'data' => $activity,
    ]);
    }

}
