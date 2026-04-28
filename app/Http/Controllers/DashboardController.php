<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // For the dashboard, we might want to pass initial vehicle data
        $vehicles = \App\Models\Vehicle::with('latestLocation')->get();
        return view('dashboard', compact('vehicles'));
    }
}
