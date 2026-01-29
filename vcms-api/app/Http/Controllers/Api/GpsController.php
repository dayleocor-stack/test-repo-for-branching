<?php

namespace App\Http\Controllers\Api;

use App\Models\GpsTrack;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GpsController extends \App\Http\Controllers\Controller
{
    /**
     * Log GPS location
     */
    public function track(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'accuracy' => 'nullable|numeric',
            'device_id' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $track = GpsTrack::create([
                'enforcer_id' => $request->user()->id,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'accuracy' => $request->accuracy,
                'device_id' => $request->device_id,
                'tracked_at' => now(),
            ]);

            return response()->json([
                'message' => 'Location tracked successfully',
                'data' => $track,
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to track location'], 500);
        }
    }

    /**
     * Get GPS history for enforcer
     */
    public function history(Request $request): JsonResponse
    {
        $enforcer_id = $request->query('enforcer_id', $request->user()->id);

        $query = GpsTrack::where('enforcer_id', $enforcer_id)
            ->orderBy('tracked_at', 'desc');

        if ($request->has('from_date')) {
            $query->whereDate('tracked_at', '>=', $request->from_date);
        }

        if ($request->has('to_date')) {
            $query->whereDate('tracked_at', '<=', $request->to_date);
        }

        $tracks = $query->paginate($request->get('per_page', 100));

        return response()->json($tracks);
    }

    /**
     * Get latest GPS location for enforcer
     */
    public function latest(Request $request): JsonResponse
    {
        $enforcer_id = $request->query('enforcer_id', $request->user()->id);

        $track = GpsTrack::where('enforcer_id', $enforcer_id)
            ->orderBy('tracked_at', 'desc')
            ->first();

        if (!$track) {
            return response()->json(['error' => 'No location data found'], 404);
        }

        return response()->json(['data' => $track]);
    }

    /**
     * Get real-time locations for all team enforcers
     */
    public function teamLocations(Request $request): JsonResponse
    {
        $team_id = $request->user()->teams()->first()?->id;

        if (!$team_id) {
            return response()->json(['error' => 'User not in any team'], 403);
        }

        $enforcer_ids = \DB::table('team_members')
            ->where('team_id', $team_id)
            ->pluck('user_id');

        $locations = GpsTrack::whereIn('enforcer_id', $enforcer_ids)
            ->orderBy('tracked_at', 'desc')
            ->get()
            ->groupBy('enforcer_id')
            ->map(fn($tracks) => $tracks->first());

        return response()->json([
            'team_id' => $team_id,
            'locations' => $locations,
        ]);
    }
}
