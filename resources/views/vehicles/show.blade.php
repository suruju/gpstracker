@extends('layouts.app')

@section('header', 'Vehicle History')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-4 gap-6 h-[calc(100vh-10rem)]">
    <!-- Sidebar Details -->
    <div class="lg:col-span-1 bg-slate-800 rounded-xl border border-slate-700 overflow-hidden flex flex-col">
        <div class="p-6 border-b border-slate-700">
            <h1 class="text-2xl font-bold text-white mb-1">{{ $vehicle->license_plate }}</h1>
            <p class="text-slate-400 text-sm">
                {{ $vehicle->model }} • {{ $vehicle->driver_name }}
                @if($vehicle->mobile_number)<br>📞 {{ $vehicle->mobile_number }}@endif
            </p>
            
            @if($vehicle->user)
            <div class="mt-4 p-3 bg-indigo-500/10 border border-indigo-500/20 rounded-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="flex items-center">
                            <span class="px-2 py-1 rounded bg-indigo-500/20 text-indigo-300 text-xs font-medium mr-2">Assigned Driver</span>
                            <span class="text-white font-medium">{{ $vehicle->user->name }}</span>
                        </div>
                        <div class="text-slate-400 text-sm mt-1">
                            <div>📧 {{ $vehicle->user->email }}</div>
                            <div>📞 {{ $vehicle->user->mobile_number }}</div>
                        </div>
                    </div>
                    <div class="text-xs text-slate-500">
                        Driver ID: {{ $vehicle->user->id }}
                    </div>
                </div>
            </div>
            @else
            <div class="mt-4 p-3 bg-slate-700/30 border border-slate-600 rounded-lg">
                <div class="text-slate-400 text-sm">
                    <span class="text-slate-500">No driver assigned.</span>
                    <a href="{{ route('vehicles.edit', $vehicle->id) }}" class="text-indigo-400 hover:text-indigo-300 ml-2">Assign a driver</a>
                </div>
            </div>
            @endif
        </div>
        
        <div class="p-6 border-b border-slate-700">
            <label class="block text-sm font-medium text-slate-300 mb-2">Select Date</label>
            <input type="date" id="historyDate" value="{{ now()->toDateString() }}" class="w-full bg-slate-900 border border-slate-700 text-white rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>

        <div class="flex-1 overflow-y-auto">
            <div class="p-6 space-y-4">
                 <h4 class="text-xs uppercase text-slate-500 font-semibold mb-4">Sessions</h4>
                 <div id="sessionList" class="space-y-2">
                     <!-- Sessions injected here -->
                     <div class="text-slate-500 text-sm italic">Select a date to view sessions</div>
                 </div>
            </div>
            
            <div class="p-6 border-t border-slate-700">
                <h4 class="text-xs uppercase text-slate-500 font-semibold mb-4">Stats</h4>
                <div class="flex justify-between">
                    <span class="text-slate-400">Total Points</span>
                    <span id="pointCount" class="text-white font-mono">0</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Map -->
    <div class="lg:col-span-3 bg-gradient-to-br from-slate-800/60 to-slate-800/40 rounded-2xl border border-slate-700 overflow-hidden relative shadow-lg">
        <div id="map" class="w-full h-full z-0 rounded-r-xl"></div>
        <div id="loadingOverlay" class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center z-10 hidden">
            <div class="animate-spin rounded-full h-12 w-12 border-4 border-indigo-500 border-t-transparent"></div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const map = L.map('map').setView([27.7172, 85.3240], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 22,
            maxNativeZoom: 19,
            attribution: '&copy; OpenStreetMap' 
        }).addTo(map);

        let polyline = null;
        let startMarker = null;
        let endMarker = null;
        let layers = [];

        const dateInput = document.getElementById('historyDate');
        const sessionList = document.getElementById('sessionList');
        const pointCount = document.getElementById('pointCount');
        const loadingOverlay = document.getElementById('loadingOverlay');

        // Auto-load on date change
        dateInput.addEventListener('change', loadSessions);

        // Initial Load
        loadSessions();

        function loadSessions() {
            const date = dateInput.value;
            showLoading(true);
            
            // Clear map
            clearMap();
            sessionList.innerHTML = '<div class="text-slate-400 text-sm">Loading sessions...</div>';

            fetch(`/api/v1/vehicles/{{ $vehicle->id }}/sessions?date=${date}`)
                .then(res => res.json())
                .then(sessions => {
                    renderSessionList(sessions);
                    // Also load "All" data by default or empty?
                    // Let's load all data for the day to show overview
                    loadHistory(null); // null session = all day
                })
                .catch(err => {
                    console.error(err);
                    sessionList.innerHTML = '<div class="text-red-400 text-sm">Failed to load sessions.</div>';
                    showLoading(false);
                });
        }

        function renderSessionList(sessions) {
            sessionList.innerHTML = '';

            // "All" Option
            const allBtn = document.createElement('button');
            allBtn.className = 'w-full text-left p-3 rounded-lg bg-indigo-500/10 text-indigo-300 hover:bg-indigo-500/20 transition-colors text-sm font-medium border border-indigo-500/20';
            allBtn.innerHTML = `<span>Show Entire Day</span>`;
            allBtn.onclick = () => loadHistory(null);
            sessionList.appendChild(allBtn);

            if (sessions.length === 0) {
                const empty = document.createElement('div');
                empty.className = 'text-slate-500 text-sm p-2';
                empty.textContent = 'No recorded sessions for this date.';
                sessionList.appendChild(empty);
                return;
            }

            sessions.forEach(session => {
                const btn = document.createElement('button');
                btn.className = 'w-full text-left p-3 rounded-lg bg-slate-700/50 hover:bg-slate-700 text-slate-300 transition-colors text-sm border border-transparent hover:border-slate-600 mb-1';
                
                const start = new Date(session.start_time).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
                const end = new Date(session.end_time).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
                
                btn.innerHTML = `
                    <div class="flex justify-between items-center">
                        <span class="font-bold text-white">${start} - ${end}</span>
                        <span class="text-xs bg-slate-800 px-2 py-1 rounded text-slate-400">${session.point_count} pts</span>
                    </div>
                    <div class="text-xs text-slate-500 mt-1 truncate" title="${session.session_id}">ID: ${session.session_id.substr(0,8)}...</div>
                `;
                
                btn.onclick = () => {
                    // Highlight logic could go here
                    loadHistory(session.session_id);
                };
                sessionList.appendChild(btn);
            });
        }

        function loadHistory(sessionId) {
            const date = dateInput.value;
            showLoading(true);
            
            let url = `/api/v1/vehicles/{{ $vehicle->id }}/history?date=${date}`;
            if (sessionId) url += `&session_id=${sessionId}`;

            fetch(url)
                .then(res => res.json())
                .then(data => {
                    pointCount.textContent = data.length;
                    drawMap(data);
                    showLoading(false);
                })
                .catch(err => {
                    alert('Failed to load history data');
                    showLoading(false);
                });
        }

        function drawMap(data) {
            clearMap();

            if (data.length === 0) {
                if (!loadingOverlay.classList.contains('hidden')) showLoading(false);
                return;
            }

            const latlngs = data.map(pt => [pt.latitude, pt.longitude]);
            polyline = L.polyline(latlngs, {color: '#6366f1', weight: 4}).addTo(map);
            layers.push(polyline);
            
            // Markers
            if (data.length > 0) {
                startMarker = L.marker(latlngs[0]).addTo(map).bindPopup(`Start: ${new Date(data[0].recorded_at).toLocaleTimeString()}`);
                endMarker = L.marker(latlngs[latlngs.length - 1]).addTo(map).bindPopup(`End: ${new Date(data[data.length-1].recorded_at).toLocaleTimeString()}`);
                layers.push(startMarker, endMarker);
            }

            map.fitBounds(polyline.getBounds());
        }

        function clearMap() {
            layers.forEach(l => map.removeLayer(l));
            layers = [];
        }

        function showLoading(show) {
            if (show) loadingOverlay.classList.remove('hidden');
            else loadingOverlay.classList.add('hidden');
        }
    });
</script>
@endpush
@endsection
