<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>GPS Tracker</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gradient-to-b from-slate-900 via-slate-900 to-slate-800 text-slate-100">
    <div class="min-h-screen flex flex-col">
        <header class="bg-slate-900/60 backdrop-blur sticky top-0 z-30 border-b border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <div class="flex items-center gap-4">
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-md bg-gradient-to-br from-indigo-500 to-purple-500 flex items-center justify-center text-white font-bold">FT</div>
                            <div class="hidden sm:block">
                                <div class="text-lg font-semibold">FleetTrack</div>
                                <div class="text-xs text-slate-400">GPS Monitoring</div>
                            </div>
                        </a>
                        <nav class="hidden sm:flex items-center gap-2 ml-6">
                            <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('dashboard') ? 'text-white bg-slate-800/60' : 'text-slate-300 hover:text-white hover:bg-slate-800/30' }}">Dashboard</a>
                            <a href="{{ route('vehicles.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('vehicles.*') ? 'text-white bg-slate-800/60' : 'text-slate-300 hover:text-white hover:bg-slate-800/30' }}">Vehicles</a>
                            <a href="{{ route('tracker') }}" target="_blank" class="px-3 py-2 rounded-md text-sm font-medium text-slate-300 hover:text-white hover:bg-slate-800/30">Tracker</a>
                        </nav>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="hidden sm:block">
                            <input placeholder="Search vehicles..." class="px-3 py-2 rounded-md bg-slate-800/40 text-sm placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500" />
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="text-sm text-slate-400 hidden sm:block">{{ auth()->user()->name ?? 'Guest' }}</div>
                            <div class="w-9 h-9 rounded-full bg-slate-700 flex items-center justify-center text-slate-200">U</div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
            @if(session('success'))
                <div class="mb-6 bg-emerald-500/10 border border-emerald-500/20 text-emerald-300 px-4 py-3 rounded-lg flex items-center shadow-sm">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-6">
                <h2 class="text-3xl font-extrabold tracking-tight text-white">@yield('header')</h2>
                @hasSection('subheader')
                    <p class="text-slate-400 mt-1">@yield('subheader')</p>
                @endif
            </div>

            <main class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-3 hidden lg:block">
                    <aside class="space-y-4 sticky top-28">
                        <div class="bg-slate-800/40 border border-slate-700 rounded-lg p-4">
                            <div class="text-xs text-slate-400">Logged in as</div>
                            <div class="text-sm font-medium text-white">{{ auth()->user()->name ?? 'Guest' }}</div>
                        </div>
                        <div class="bg-slate-800/20 border border-slate-700 rounded-lg p-3">
                            <a href="{{ route('dashboard') }}" class="block text-sm py-2 px-3 rounded hover:bg-slate-800/40">Overview</a>
                            <a href="{{ route('vehicles.index') }}" class="block text-sm py-2 px-3 rounded hover:bg-slate-800/40">Vehicles</a>
                            <a href="{{ route('tracker') }}" target="_blank" class="block text-sm py-2 px-3 rounded hover:bg-slate-800/40">Tracker</a>
                        </div>
                    </aside>
                </div>

                <div class="lg:col-span-9">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>
    @stack('scripts')
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js')
                    .then(registration => {
                        console.log('ServiceWorker registration successful');
                    })
                    .catch(err => {
                        console.log('ServiceWorker registration failed: ', err);
                    });
            });
        }
    </script>
</body>
</html>
