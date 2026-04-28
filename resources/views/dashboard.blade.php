@extends('layouts.app')

@section('header', 'Dashboard')

@section('content')
<div class="relative h-[calc(100vh-6.5rem)] rounded-2xl overflow-hidden">
    <div class="absolute left-6 top-6 w-80 bg-slate-900/30 glass border border-slate-700 rounded-xl p-4 shadow-lg">
        <h4 class="text-sm font-semibold text-white">Active Vehicles</h4>
        <div class="mt-3 space-y-2 max-h-72 overflow-y-auto">
            @forelse($vehicles as $vehicle)
                <button onclick="focusVehicle({{ $vehicle->id }})" class="w-full text-left bg-transparent hover:bg-slate-800/50 rounded-lg p-3 flex items-center justify-between transition-colors">
                    <div>
                        <div class="font-medium text-white">{{ $vehicle->license_plate }}</div>
                        <div class="text-xs muted">{{ $vehicle->driver_name ?? 'No Driver' }}</div>
                    </div>
                    <div class="text-xs">
                        @if($vehicle->latestLocation)
                            <span class="inline-flex items-center gap-2 text-aqua">● <span class="text-xs">Online</span></span>
                        @else
                            <span class="text-slate-500">Offline</span>
                        @endif
                    </div>
                </button>
            @empty
                <div class="text-center text-slate-500 py-4">No vehicles found.</div>
            @endforelse
        </div>
    </div>

    <div id="map" class="absolute inset-0 z-0"></div>

    <div class="absolute right-6 top-6 bottom-6 w-96 glass border border-slate-700 rounded-xl p-4 shadow-2xl overflow-hidden">
        <div class="flex items-start justify-between">
            <div>
                <h3 class="text-lg font-semibold text-white">Trip Overview</h3>
                <div class="text-xs muted">Select a vehicle to view trip metrics</div>
            </div>
            <div class="ml-4">
                <button class="btn-primary">Live</button>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-2 gap-3">
            <div class="card p-3">
                <div class="text-xs muted">Speed</div>
                <div class="text-2xl font-bold text-white">— km/h</div>
            </div>
            <div class="card p-3">
                <div class="text-xs muted">Safety</div>
                <div class="text-2xl font-bold text-aqua">— %</div>
            </div>
        </div>

        <div class="mt-4">
            <h4 class="text-sm muted">Trip Graph</h4>
            <div id="tripChart" class="mt-2 bg-slate-900/40 rounded-md h-36 flex items-center justify-center text-slate-500">No data</div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Map
        const map = L.map('map').setView([27.7172, 85.3240], 13); // Default to Kathmandu or any center

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 22,
            maxNativeZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // Vehicle Markers
        const vehicles = @json($vehicles);
        const markers = {};

        vehicles.forEach(vehicle => {
            if (vehicle.latest_location) {
                const lat = vehicle.latest_location.latitude;
                const lng = vehicle.latest_location.longitude;
                
                const marker = L.marker([lat, lng])
                    .addTo(map)
                    .bindPopup(`<b>${vehicle.license_plate}</b><br>${vehicle.driver_name || 'No Driver'}<br>Speed: ${vehicle.latest_location.speed || 0} km/h`);
                
                markers[vehicle.id] = marker;
            }
        });

        // Function to focus on vehicle
        window.focusVehicle = function(id) {
            if (markers[id]) {
                const marker = markers[id];
                map.flyTo(marker.getLatLng(), 16);
                marker.openPopup();
            }
        }
        
        // Real-time updates polling (Simple version)
        setInterval(fetchLocations, 5000);

        function fetchLocations() {
           fetch('{{ route("vehicles.index") }}' + '/../api/v1/vehicles') // Hacky url construction or use named route in JS
                .then(res => res.json())
                .then(data => {
                    data.forEach(v => {
                        if (v.latest_location) {
                             const lat = v.latest_location.latitude;
                             const lng = v.latest_location.longitude;
                             
                             if (markers[v.id]) {
                                 markers[v.id].setLatLng([lat, lng]);
                             } else {
                                 markers[v.id] = L.marker([lat, lng])
                                    .addTo(map)
                                    .bindPopup(`<b>${v.license_plate}</b><br>${v.driver_name || 'No Driver'}`);
                             }
                        }
                    });
                });
        }
    });
</script>
@endpush
@endsection
