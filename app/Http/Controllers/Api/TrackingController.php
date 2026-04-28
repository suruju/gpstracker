<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function store(Request $request)
    {
        // Check if batch upload
        if ($request->has('locations') && is_array($request->input('locations'))) {
            $validated = $request->validate([
                'locations' => 'required|array',
                'locations.*.vehicle_id' => 'required|exists:vehicles,id',
                'locations.*.latitude' => 'required|numeric',
                'locations.*.longitude' => 'required|numeric',
                'locations.*.speed' => 'nullable|numeric',
                'locations.*.heading' => 'nullable|numeric',
                'locations.*.recorded_at' => 'nullable|date',
                'locations.*.session_id' => 'nullable|string',
            ]);

            $locations = [];
            foreach ($validated['locations'] as $data) {
                $locations[] = [
                    'vehicle_id' => $data['vehicle_id'],
                    'session_id' => $data['session_id'] ?? null,
                    'latitude' => $data['latitude'],
                    'longitude' => $data['longitude'],
                    'speed' => $data['speed'] ?? 0,
                    'heading' => $data['heading'] ?? 0,
                    'recorded_at' => isset($data['recorded_at']) ? \Illuminate\Support\Carbon::parse($data['recorded_at'])->toDateTimeString() : now()->toDateTimeString(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            \App\Models\LocationHistory::insert($locations);
            return response()->json(['message' => 'Batch locations synced', 'count' => count($locations)]);
        }

        // Single location upload
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'speed' => 'nullable|numeric',
            'heading' => 'nullable|numeric',
            'recorded_at' => 'nullable|date',
            'session_id' => 'nullable|string',
        ]);

        $vehicle = \App\Models\Vehicle::findOrFail($validated['vehicle_id']);
        
        $location = $vehicle->locationHistory()->create([
            'session_id' => $validated['session_id'] ?? null,
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'speed' => $validated['speed'] ?? 0,
            'heading' => $validated['heading'] ?? 0,
            'recorded_at' => isset($validated['recorded_at']) ? \Illuminate\Support\Carbon::parse($validated['recorded_at'])->toDateTimeString() : now()->toDateTimeString(),
        ]);

        return response()->json(['message' => 'Location updated', 'data' => $location]);
    }
}
