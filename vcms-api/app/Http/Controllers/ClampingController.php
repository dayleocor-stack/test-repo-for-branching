<?php

namespace App\Http\Controllers;

use App\Models\Clamping;
use Illuminate\Http\Request;

class ClampingController extends Controller
{
    /**
     * Display a listing of clampings
     */
    public function index(Request $request)
    {
        $query = Clamping::with(['user', 'zone']);

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by zone
        if ($request->has('zone_id')) {
            $query->where('zone_id', $request->zone_id);
        }

        // Sort
        $clampings = $query->orderBy('clamped_date', 'desc')->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $clampings,
        ]);
    }

    /**
     * Store a newly created clamping
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'zone_id' => 'required|exists:parking_zones,id',
            'plate_number' => 'required|string|max:20',
            'violation_type' => 'required|string|max:100',
            'amount_due' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $clamping = Clamping::create([
            'user_id' => $request->user()->id,
            'zone_id' => $validated['zone_id'],
            'plate_number' => $validated['plate_number'],
            'violation_type' => $validated['violation_type'],
            'amount_due' => $validated['amount_due'],
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
            'clamped_date' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Clamping created successfully',
            'data' => $clamping->load(['user', 'zone']),
        ], 201);
    }

    /**
     * Display the specified clamping
     */
    public function show(Clamping $clamping)
    {
        return response()->json([
            'success' => true,
            'data' => $clamping->load(['user', 'zone', 'payment']),
        ]);
    }

    /**
     * Update the specified clamping
     */
    public function update(Request $request, Clamping $clamping)
    {
        $validated = $request->validate([
            'plate_number' => 'sometimes|string|max:20',
            'violation_type' => 'sometimes|string|max:100',
            'amount_due' => 'sometimes|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $clamping->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Clamping updated successfully',
            'data' => $clamping,
        ]);
    }

    /**
     * Delete the specified clamping
     */
    public function destroy(Clamping $clamping)
    {
        $clamping->delete();

        return response()->json([
            'success' => true,
            'message' => 'Clamping deleted successfully',
        ]);
    }

    /**
     * Update clamping status
     */
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,released,paid',
        ]);

        $clamping = Clamping::findOrFail($id);
        $clamping->update([
            'status' => $validated['status'],
            'released_date' => in_array($validated['status'], ['released', 'paid']) ? now() : $clamping->released_date,
            'released_by' => in_array($validated['status'], ['released', 'paid']) ? $request->user()->name : $clamping->released_by,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully',
            'data' => $clamping,
        ]);
    }
}
