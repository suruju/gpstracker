<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class VehicleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vehicles = \App\Models\Vehicle::all();
        return view('vehicles.index', compact('vehicles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $drivers = User::where('role', 'driver')->get();
        return view('vehicles.create', compact('drivers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'license_plate' => 'required|unique:vehicles',
            'model' => 'nullable|string',
            'driver_name' => 'nullable|string',
            'mobile_number' => 'nullable|string|max:20',
            'device_token' => 'nullable|unique:vehicles',
            'user_id' => 'nullable|exists:users,id',
        ]);

        \App\Models\Vehicle::create($validated);
        return redirect()->route('vehicles.index')->with('success', 'Vehicle created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $vehicle = \App\Models\Vehicle::findOrFail($id);
        $drivers = User::where('role', 'driver')->get();
        return view('vehicles.edit', compact('vehicle', 'drivers'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $vehicle = \App\Models\Vehicle::findOrFail($id);
        return view('vehicles.show', compact('vehicle'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $vehicle = \App\Models\Vehicle::findOrFail($id);
        $validated = $request->validate([
            'license_plate' => 'required|unique:vehicles,license_plate,' . $id,
            'model' => 'nullable|string',
            'driver_name' => 'nullable|string',
            'mobile_number' => 'nullable|string|max:20',
            'device_token' => 'nullable|unique:vehicles,device_token,' . $id,
            'user_id' => 'nullable|exists:users,id',
        ]);

        $vehicle->update($validated);
        return redirect()->route('vehicles.index')->with('success', 'Vehicle updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        \App\Models\Vehicle::destroy($id);
        return redirect()->route('vehicles.index')->with('success', 'Vehicle deleted.');
    }

    // API Methods
    public function apiIndex()
    {
        return \App\Models\Vehicle::with('latestLocation')->get();
    }

    public function history(Request $request, string $id)
    {
        $date = $request->query('date', now()->toDateString());
        $sessionId = $request->query('session_id');
        $vehicle = \App\Models\Vehicle::findOrFail($id);
        
        $query = $vehicle->locationHistory()
            ->whereDate('recorded_at', $date);

        if ($sessionId) {
            $query->where('session_id', $sessionId);
        }

        return $query->orderBy('recorded_at')
            ->get();
    }

    public function sessions(Request $request, string $id)
    {
        $date = $request->query('date', now()->toDateString());
        
        return \App\Models\LocationHistory::where('vehicle_id', $id)
            ->whereDate('recorded_at', $date)
            ->whereNotNull('session_id')
            ->select('session_id')
            ->selectRaw('MIN(recorded_at) as start_time')
            ->selectRaw('MAX(recorded_at) as end_time')
            ->selectRaw('COUNT(*) as point_count')
            ->groupBy('session_id')
            ->orderBy('start_time')
            ->get();
    }

    public function drivers()
    {
        $drivers = User::where('role', 'driver')
            ->withCount('vehicles')
            ->orderBy('name')
            ->get();
        
        return view('drivers.index', compact('drivers'));
    }
}
