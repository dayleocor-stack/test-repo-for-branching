<?php

namespace App\Http\Controllers\Api;

use App\Models\ClampingRecord;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ClampingController extends \App\Http\Controllers\Controller
{
    /**
     * Get all clamping records
     */
    public function index(Request $request): JsonResponse
    {
        $query = ClampingRecord::with(['enforcer', 'zone', 'payments'])
            ->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by enforcer (for mobile app)
        if ($request->has('enforcer_id')) {
            $query->where('enforcer_id', $request->enforcer_id);
        }

        // Filter by date range
        if ($request->has('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->has('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $records = $query->paginate($request->get('per_page', 15));

        return response()->json($records);
    }

    /**
     * Create a new clamping record
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'enforcer_id' => 'required|exists:users,id',
            'license_plate' => 'required|string',
            'vehicle_brand' => 'required|string',
            'vehicle_model' => 'required|string',
            'vehicle_color' => 'required|string',
            'violation_type' => 'required|in:no_parking,expired_meter,reserved_spot,handicap_violation,other',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'zone_id' => 'nullable|exists:parking_zones,id',
            'photo' => 'nullable|image|max:5120',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $record = new ClampingRecord($request->validated());

            if ($request->hasFile('photo')) {
                $path = $request->file('photo')->store('clampings', 'public');
                $record->photo = $path;
            }

            $record->save();
            $record->ticket_number = $record->generateTicketNumber();
            $record->save();

            return response()->json([
                'message' => 'Clamping record created successfully',
                'data' => $record->load(['enforcer', 'zone']),
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to create record'], 500);
        }
    }

    /**
     * Get single clamping record
     */
    public function show($id): JsonResponse
    {
        $record = ClampingRecord::with(['enforcer', 'zone', 'payments', 'releasedBy'])
            ->find($id);

        if (!$record) {
            return response()->json(['error' => 'Record not found'], 404);
        }

        return response()->json(['data' => $record]);
    }

    /**
     * Update clamping record
     */
    public function update(Request $request, $id): JsonResponse
    {
        $record = ClampingRecord::find($id);

        if (!$record) {
            return response()->json(['error' => 'Record not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'sometimes|in:recorded,clamped,released,paid',
            'description' => 'sometimes|string',
            'released_at' => 'sometimes|date',
            'release_reason' => 'sometimes|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $record->update($request->validated());

        return response()->json([
            'message' => 'Record updated successfully',
            'data' => $record,
        ]);
    }

    /**
     * Release a clamped vehicle
     */
    public function release(Request $request, $id): JsonResponse
    {
        $record = ClampingRecord::find($id);

        if (!$record) {
            return response()->json(['error' => 'Record not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'release_reason' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $record->update([
            'status' => 'released',
            'released_at' => now(),
            'released_by' => $request->user()->id,
            'release_reason' => $request->release_reason,
        ]);

        return response()->json([
            'message' => 'Vehicle released successfully',
            'data' => $record,
        ]);
    }
}
