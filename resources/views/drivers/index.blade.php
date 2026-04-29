@extends('layouts.app')

@section('header', 'Registered Drivers')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-white">Registered Drivers</h1>
            <p class="text-slate-400">List of all drivers with their mobile numbers and assigned vehicles</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('vehicles.index') }}" class="btn-secondary">
                View Vehicles
            </a>
            <a href="{{ route('dashboard') }}" class="btn-primary">
                Dashboard
            </a>
        </div>
    </div>

    <div class="glass border border-slate-700 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-800/50">
                    <tr>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-slate-300">Driver</th>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-slate-300">Mobile Number</th>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-slate-300">Email</th>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-slate-300">Assigned Vehicles</th>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-slate-300">APK Download</th>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-slate-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @forelse($drivers as $driver)
                        <tr class="hover:bg-slate-800/30 transition-colors">
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-blue-500/20 flex items-center justify-center">
                                        <span class="text-blue-400 font-semibold">{{ substr($driver->name, 0, 1) }}</span>
                                    </div>
                                    <div>
                                        <div class="font-medium text-white">{{ $driver->name }}</div>
                                        <div class="text-xs text-slate-500">ID: {{ $driver->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                    <span class="font-mono text-white">{{ $driver->mobile_number ?? 'Not set' }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="text-slate-300">{{ $driver->email }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex flex-col gap-1">
                                    @if($driver->vehicles_count > 0)
                                        <span class="inline-flex items-center gap-1 text-aqua">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            {{ $driver->vehicles_count }} vehicle(s)
                                        </span>
                                        @php
                                            $assignedVehicles = $driver->vehicles ?? collect();
                                        @endphp
                                        @if($assignedVehicles->count() > 0)
                                            <div class="text-xs text-slate-400">
                                                @foreach($assignedVehicles->take(2) as $vehicle)
                                                    <div>{{ $vehicle->license_plate }}</div>
                                                @endforeach
                                                @if($assignedVehicles->count() > 2)
                                                    <div>+{{ $assignedVehicles->count() - 2 }} more</div>
                                                @endif
                                            </div>
                                        @endif
                                    @else
                                        <span class="text-slate-500">No vehicles assigned</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <a href="{{ asset('fleet_tracker_app.apk') }}" download 
                                   class="inline-flex items-center gap-2 px-3 py-1.5 bg-blue-500/20 hover:bg-blue-500/30 text-blue-400 rounded-lg text-sm transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                    </svg>
                                    Download APK
                                </a>
                                <div class="text-xs text-slate-500 mt-1">v1.0 | Android 8.0+</div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex gap-2">
                                    <a href="{{ route('vehicles.create') }}?driver_id={{ $driver->id }}" 
                                       class="px-3 py-1.5 bg-slate-700 hover:bg-slate-600 text-white rounded-lg text-sm transition-colors">
                                        Assign Vehicle
                                    </a>
                                    <button class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-white rounded-lg text-sm transition-colors">
                                        View Details
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 px-4 text-center">
                                <div class="text-slate-500">
                                    <svg class="w-12 h-12 mx-auto text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <div class="mt-3 text-lg font-medium">No drivers found</div>
                                    <p class="mt-1">Register drivers at <a href="{{ route('register') }}" class="text-blue-400 hover:underline">Registration page</a></p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($drivers->count() > 0)
            <div class="px-4 py-3 bg-slate-800/30 border-t border-slate-700">
                <div class="flex justify-between items-center">
                    <div class="text-sm text-slate-400">
                        Showing {{ $drivers->count() }} driver(s)
                    </div>
                    <div class="text-sm text-slate-400">
                        APK download available for all drivers
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div class="mt-8 glass border border-slate-700 rounded-xl p-6">
        <h3 class="text-lg font-semibold text-white mb-4">Driver App Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-slate-800/40 rounded-lg p-4">
                <div class="flex items-center gap-3 mb-3">
                    <div class="p-2 bg-blue-500/20 rounded-lg">
                        <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <div class="font-medium text-white">Android App</div>
                        <div class="text-xs text-slate-400">Fleet Tracker v1.0</div>
                    </div>
                </div>
                <p class="text-sm text-slate-300">Drivers can download the APK to enable real-time tracking of their assigned vehicles.</p>
            </div>
            
            <div class="bg-slate-800/40 rounded-lg p-4">
                <div class="flex items-center gap-3 mb-3">
                    <div class="p-2 bg-green-500/20 rounded-lg">
                        <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <div>
                        <div class="font-medium text-white">Background Tracking</div>
                        <div class="text-xs text-slate-400">Always active</div>
                    </div>
                </div>
                <p class="text-sm text-slate-300">App runs in background with low battery consumption, sending location updates every 30 seconds.</p>
            </div>
            
            <div class="bg-slate-800/40 rounded-lg p-4">
                <div class="flex items-center gap-3 mb-3">
                    <div class="p-2 bg-purple-500/20 rounded-lg">
                        <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <div>
                        <div class="font-medium text-white">API Integration</div>
                        <div class="text-xs text-slate-400">REST API endpoint</div>
                    </div>
                </div>
                <p class="text-sm text-slate-300">App sends data to <code class="text-xs bg-slate-900 px-1 py-0.5 rounded">POST /api/v1/update-location</code> for real-time tracking.</p>
            </div>
        </div>
    </div>
</div>
@endsection