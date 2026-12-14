<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activities;
use App\Models\Entities;
use Illuminate\Support\Facades\DB;


class VisitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $visits = Activities::all();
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

        $totalVisits = Activities::count();
        $notVisitedCount = Activities::where('status', 'NOT_VISITED')->count();
        $visitedCount = Activities::where('status', 'VISITED')->count();

        return view('visits.index', compact('visits', 'totalVisits', 'notVisitedCount', 'visitedCount'));
    }

    public function create(){
        $entities = Entities::all();

        return view('visits.create', compact('entities'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request){
    $validated = $request->validate([
        'entity_id'  => ['required', 'exists:entities,id'],
        'segment'    => ['required'],
        'date'       => ['required'],
        'sales_name' => ['required', 'min:3'],
    ]);

    try {
        $activityId = DB::transaction(function () use ($validated) {
            $now = now();

            $salesId = DB::table('sales')->insertGetId([
                'name'       => $validated['sales_name'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $newActivity = [
                'sales_id'   => $salesId,
                'entity_id'  => $validated['entity_id'],
                'segment'    => $validated['segment'],
                'visit_date' => $validated['date'],
                'created_at' => $now,
                'updated_at' => $now,
            ];

            return DB::table('activities')->insertGetId($newActivity);
        });

        return redirect()->route('visits.index')->with('success', 'Data berhasil di simpan');
    } catch (\Throwable $e) {
        return response()->json([
            'message' => 'Gagal menyimpan data',
            'error'   => $e->getMessage(),
        ], 500);
    }
    }

    /**
     * Display the specified resource.
     */
    public function show($visit)
    {
        $activity = Activities::with('entity', 'sales')->findOrFail($visit);
        return view('visits.show', compact('activity'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $visit)
    {
        $validated = $request->validate([
            'status' => ['required'],
        ]);

        try {
            $activity = Activities::findOrFail($visit);

            $activity->update([
                'status' => $validated['status'],
            ]);

            return redirect()
                ->route('visits.index')
                ->with('success', 'Status visit berhasil diperbarui.');
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui status visit.'. $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
