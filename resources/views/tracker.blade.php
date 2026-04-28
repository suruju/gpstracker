@extends('layouts.app')

@section('header', 'Mobile Tracker')

@section('content')
<div class="max-w-md mx-auto bg-gradient-to-br from-slate-800/60 to-slate-800/40 rounded-2xl border border-slate-700 p-6 text-center shadow-xl">
    <div class="mb-6">
        <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-500 text-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-md">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        </div>
        <h2 class="text-xl font-bold text-white mb-2">Device Tracker</h2>
        <p class="text-slate-400 text-sm">Keep this tab open to track your location.</p>
        <div class="mt-3 bg-amber-500/20 border border-amber-500/40 rounded-lg p-3 text-left">
            <p class="text-amber-300 text-xs flex items-start gap-2">
                <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <span><strong>Important:</strong> Keep your screen ON while tracking. Locking your phone will pause GPS tracking.</span>
            </p>
        </div>
    </div>

    <div class="space-y-4">
        <div>
            <label class="block text-left text-sm font-medium text-slate-300 mb-1">Select Vehicle</label>
            <select id="vehicleSelect" class="w-full bg-slate-800/40 border border-slate-700 text-white rounded-lg p-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                <option value="">-- Select --</option>
            </select>
        </div>
        
            <div id="statusArea" class="hidden">
            <div class="bg-slate-800/30 rounded-lg p-4 mb-4 text-left font-mono text-xs text-slate-300">
                <div>Status: <span id="statusText" class="text-yellow-400">Ready</span></div>
                <div>Lat: <span id="latDisplay">-</span></div>
                <div>Lng: <span id="lngDisplay">-</span></div>
                <div>Updates: <span id="updateCount">0</span></div>
                <div id="pendingRow" class="hidden text-orange-400 font-bold mt-2">
                    ⚠️ Pending Sync: <span id="pendingCount">0</span> points
                </div>
            </div>
            
            <button id="toggleBtn" class="w-full bg-gradient-to-r from-emerald-500 to-green-400 hover:from-emerald-400 hover:to-green-300 text-slate-900 font-semibold py-3 px-4 rounded-lg transition-all shadow-md flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Start Tracking
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    const vehicleSelect = document.getElementById('vehicleSelect');
    const statusArea = document.getElementById('statusArea');
    const statusText = document.getElementById('statusText');
    const toggleBtn = document.getElementById('toggleBtn');
    const latDisplay = document.getElementById('latDisplay');
    const lngDisplay = document.getElementById('lngDisplay');
    const updateCount = document.getElementById('updateCount');
    
    // Add Sync Button dynamically
    const syncContainer = document.createElement('div');
    syncContainer.className = 'mt-2 hidden';
    syncContainer.id = 'syncContainer';
    syncContainer.innerHTML = '<button id="syncBtn" class="text-xs bg-indigo-600 hover:bg-indigo-500 text-white px-3 py-1 rounded transition-colors">Force Sync Now</button>';
    statusArea.appendChild(syncContainer);
    const syncBtn = document.getElementById('syncBtn');

    let isTracking = false;
    let watchId = null;
    let count = 0;
    let currentSessionId = null;
    let lastSentTime = 0;
    const THROTTLE_MS = 5000; // 5 seconds
    
    const STORAGE_KEY = 'offline_locations';
    const VEHICLE_CACHE_KEY = 'cached_vehicles';
    const SESSION_KEY = 'current_session_id';

    // Show interval info
    const infoDiv = document.createElement('div');
    infoDiv.className = 'text-slate-500 text-[10px] mt-1';
    infoDiv.textContent = 'Update Interval: ~5s';
    statusArea.querySelector('.font-mono').appendChild(infoDiv);

    // Initialize logic
    init();

    function init() {
        loadVehicles();
        recoverSession();
        updatePendingDisplay(); // Show pending count immediately
        checkOfflineData();
        
        // Listeners
        vehicleSelect.addEventListener('change', handleVehicleSelection);
        toggleBtn.addEventListener('click', toggleTracking);
        syncBtn.addEventListener('click', syncOfflineData);
        window.addEventListener('online', handleOnline);
        window.addEventListener('offline', handleOffline);
        
        // Periodic sync check every 30 seconds (mobile browsers may not fire online event reliably)
        setInterval(() => {
            updatePendingDisplay();
            if (navigator.onLine) {
                let stored = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
                if (stored.length > 0) {
                    console.log('Periodic sync check: found pending data');
                    syncOfflineData();
                }
            }
        }, 30000);
    }
    
    function updatePendingDisplay() {
        const pendingRow = document.getElementById('pendingRow');
        const pendingCount = document.getElementById('pendingCount');
        let stored = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
        if (stored.length > 0) {
            pendingRow.classList.remove('hidden');
            pendingCount.textContent = stored.length;
        } else {
            pendingRow.classList.add('hidden');
        }
    }

    function loadVehicles() {
        // Try network first
        if (navigator.onLine) {
            fetch('/api/v1/vehicles')
                .then(res => res.json())
                .then(data => {
                    localStorage.setItem(VEHICLE_CACHE_KEY, JSON.stringify(data));
                    renderVehicles(data);
                })
                .catch(err => {
                    console.error('Failed to load vehicles', err);
                    loadVehiclesFromCache();
                });
        } else {
            loadVehiclesFromCache();
        }
    }

    function loadVehiclesFromCache() {
        const cached = localStorage.getItem(VEHICLE_CACHE_KEY);
        if (cached) {
            renderVehicles(JSON.parse(cached));
        }
    }

    function renderVehicles(data) {
        // Preserve selection if exists
        const currentVal = vehicleSelect.value;
        vehicleSelect.innerHTML = '<option value="">-- Select --</option>';
        data.forEach(v => {
            const opt = document.createElement('option');
            opt.value = v.id;
            opt.textContent = v.license_plate + (v.driver_name ? ` (${v.driver_name})` : '');
            vehicleSelect.appendChild(opt);
        });
        if (currentVal) vehicleSelect.value = currentVal;
    }

    function recoverSession() {
        const savedSession = localStorage.getItem(SESSION_KEY);
        if (savedSession) {
            currentSessionId = savedSession;
            localStorage.removeItem(SESSION_KEY);
            currentSessionId = null;
        }
    }

    function handleVehicleSelection() {
        if (vehicleSelect.value) {
            statusArea.classList.remove('hidden');
        } else {
            statusArea.classList.add('hidden');
            if (isTracking) stopTracking();
        }
    }

    function toggleTracking() {
        if (isTracking) {
            stopTracking();
        } else {
            startTracking();
        }
    }

    function startTracking() {
        if (!navigator.geolocation) {
            alert('Geolocation is not supported by your browser');
            return;
        }

        // Generate Session ID
        currentSessionId = Date.now().toString(36) + Math.random().toString(36).substr(2);
        localStorage.setItem(SESSION_KEY, currentSessionId);

        isTracking = true;
        updateToggleBtn(true);
        updateStatus(navigator.onLine ? 'Tracking Active' : 'Tracking (Offline)', 'success');

        watchId = navigator.geolocation.watchPosition(success, error, {
            enableHighAccuracy: true,
            maximumAge: 10000,
            timeout: 10000
        });
    }

    function stopTracking() {
        isTracking = false;
        if (watchId !== null) {
            navigator.geolocation.clearWatch(watchId);
            watchId = null;
        }
        
        currentSessionId = null;
        localStorage.removeItem(SESSION_KEY);
        
        updateToggleBtn(false);
        updateStatus('Stopped', 'warning');
    }

    function success(position) {
        if (!isTracking) return;

        const lat = position.coords.latitude;
        const lng = position.coords.longitude;
        const speed = position.coords.speed ? (position.coords.speed * 3.6).toFixed(1) : 0;
        const heading = position.coords.heading || 0;
        const now = Date.now();

        latDisplay.textContent = lat.toFixed(6);
        lngDisplay.textContent = lng.toFixed(6);

        // Throttle check
        if (now - lastSentTime < THROTTLE_MS) return;
        lastSentTime = now;

        const payload = {
            vehicle_id: vehicleSelect.value,
            session_id: currentSessionId,
            latitude: lat,
            longitude: lng,
            speed: speed,
            heading: heading,
            recorded_at: new Date().toISOString()
        };

        if (navigator.onLine) {
            sendLocation(payload);
        } else {
            saveOffline(payload);
        }
    }

    function sendLocation(payload) {
        axios.post('/api/v1/update-location', payload)
            .then(() => {
                count++;
                updateCount.textContent = count;
                updateStatus('Sending... OK', 'success');
                setTimeout(() => { if(isTracking) updateStatus('Tracking Active', 'success'); }, 2000);
            })
            .catch(err => {
                console.error(err);
                saveOffline(payload);
                updateStatus('Connection Lost - Saved Offline', 'warning');
            });
    }

    function saveOffline(payload) {
        let stored = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
        stored.push(payload);
        localStorage.setItem(STORAGE_KEY, JSON.stringify(stored));
        
        count++;
        updateCount.textContent = count + ' (Offline)';
        updateStatus('Saved Offline (' + stored.length + ' pending)', 'warning');
        updatePendingDisplay();
        checkOfflineData();
    }

    function syncOfflineData() {
        let stored = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
        if (stored.length === 0) {
            updateStatus('Online - No pending data', 'success');
            document.getElementById('syncContainer').classList.add('hidden');
            return;
        }

        updateStatus(`Syncing ${stored.length} offline points...`, 'warning');

        axios.post('/api/v1/update-location', { locations: stored })
            .then(res => {
                console.log('Sync complete', res.data);
                localStorage.removeItem(STORAGE_KEY);
                updateStatus('Sync Complete', 'success');
                updatePendingDisplay();
                checkOfflineData();
                setTimeout(() => { 
                    if(isTracking) updateStatus('Tracking Active', 'success'); 
                }, 2000);
            })
            .catch(err => {
                console.error('Sync failed', err);
                if (err.response && err.response.status === 422) {
                    alert('Data sync failed due to validation errors.');
                    localStorage.removeItem(STORAGE_KEY);
                    updateStatus('Sync Failed - Data Invalid', 'error');
                } else {
                    const status = err.response ? ` (Status ${err.response.status})` : ' (Network Error)';
                    updateStatus('Sync Failed' + status, 'error');
                }
                updatePendingDisplay();
            });
    }

    function checkOfflineData() {
         let stored = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
         updatePendingDisplay();
         if (stored.length > 0) {
             document.getElementById('syncContainer').classList.remove('hidden');
             if (navigator.onLine) {
                 updateStatus(`${stored.length} points waiting. Syncing...`, 'warning');
                 syncOfflineData();
             } else {
                 updateStatus(`${stored.length} points waiting to sync`, 'warning');
             }
         } else {
             document.getElementById('syncContainer').classList.add('hidden');
         }
    }

    function handleOnline() {
        updateStatus('Online - Checking sync...', 'warning');
        loadVehicles();
        syncOfflineData();
    }

    function handleOffline() {
        updateStatus('Offline Mode', 'warning');
    }

    function updateStatus(msg, type) {
        statusText.textContent = msg;
        statusText.classList.remove('text-emerald-400', 'text-yellow-400', 'text-red-400');
        if (type === 'success') statusText.classList.add('text-emerald-400');
        else if (type === 'warning') statusText.classList.add('text-yellow-400');
        else if (type === 'error') statusText.classList.add('text-red-400');
    }

    function updateToggleBtn(tracking) {
        if (tracking) {
            toggleBtn.innerHTML = '<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> Stop Tracking';
            toggleBtn.classList.replace('bg-emerald-600', 'bg-red-600');
            toggleBtn.classList.replace('hover:bg-emerald-500', 'hover:bg-red-500');
        } else {
            toggleBtn.innerHTML = '<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> Start Tracking';
            toggleBtn.classList.replace('bg-red-600', 'bg-emerald-600');
            toggleBtn.classList.replace('hover:bg-red-500', 'hover:bg-emerald-500');
        }
    }

    function error(err) {
        console.warn(`ERROR(${err.code}): ${err.message}`);
        updateStatus('GPS Error', 'error');
    }
</script>
@endpush
@endsection
