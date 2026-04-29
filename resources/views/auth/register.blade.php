<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Create Account - {{ config('app.name', 'FleetTrace') }}</title>
        @php
            $manifestPath = public_path('build/manifest.json');
            $manifest = file_exists($manifestPath) ? json_decode(file_get_contents($manifestPath), true) : null;
        @endphp

        @if($manifest && isset($manifest['resources/css/app.css']) && isset($manifest['resources/js/app.js']))
            <link rel="preload" as="style" href="{{ url('/build/'.$manifest['resources/css/app.css']['file']) }}" />
            <link rel="modulepreload" as="script" href="{{ url('/build/'.$manifest['resources/js/app.js']['file']) }}" />
            <link rel="stylesheet" href="{{ url('/build/'.$manifest['resources/css/app.css']['file']) }}" />
            <script type="module" src="{{ url('/build/'.$manifest['resources/js/app.js']['file']) }}"></script>
        @else
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="bg-gradient-to-b from-slate-900 via-slate-900 to-slate-800 text-slate-100 antialiased min-h-screen">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-12 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <!-- Left hero -->
                <div class="lg:col-span-7">
                    <a href="{{ route('landing') }}" class="inline-flex items-center gap-3 mb-8">
                        <div class="w-10 h-10 rounded-md bg-gradient-to-br from-indigo-500 to-purple-500 flex items-center justify-center text-white font-bold">FT</div>
                        <div class="hidden sm:block">
                            <div class="text-lg font-semibold">FleetTrace</div>
                            <div class="text-xs text-slate-400">GPS Monitoring</div>
                        </div>
                    </a>

                    <h1 class="text-6xl lg:text-7xl font-extrabold leading-tight tracking-tight">
                        Join <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-indigo-500">FleetTrace</span>,<br />
                        track every <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-indigo-500">vehicle</span>.
                    </h1>

                    <p class="mt-6 max-w-2xl text-slate-400 text-lg">
                        Create your account to start monitoring live GPS positions, route history, driver assignments, and trip analytics — in one dark, focused command center.
                    </p>

                    <div class="mt-10 flex flex-wrap gap-4">
                        <div class="px-5 py-3 rounded-lg border border-slate-700 text-slate-200 bg-slate-800/20">
                            <div class="text-sm">LIVE</div>
                            <div class="block font-bold">GPS</div>
                        </div>
                        <div class="px-5 py-3 rounded-lg border border-slate-700 text-slate-200 bg-slate-800/10">
                            <div class="text-sm">ROUTE</div>
                            <div class="block font-bold">Replay</div>
                        </div>
                        <div class="px-5 py-3 rounded-lg border border-slate-700 text-slate-200 bg-slate-800/10">
                            <div class="text-sm">DRIVER</div>
                            <div class="block font-bold">History</div>
                        </div>
                    </div>
                </div>

                <!-- Right sign-up card -->
                <div class="lg:col-span-5 flex justify-center">
                    <div class="w-full max-w-md bg-slate-900/40 border border-slate-700 rounded-2xl p-8 shadow-2xl">
                        <h2 class="text-2xl font-bold text-white">Create account</h2>
                        <p class="text-slate-400 mt-1">Join FleetTrace today</p>

                        <div class="mt-6 bg-slate-800/20 rounded-lg p-1 flex items-center gap-1">
                            <a href="{{ route('login') }}" class="flex-1 py-2 rounded-md text-slate-300 text-center">Sign in</a>
                            <button class="flex-1 py-2 rounded-md bg-slate-900 text-white font-medium">Create account</button>
                        </div>

                        <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
                            @csrf
                            <div>
                                <label class="text-sm text-slate-300">Full Name</label>
                                <input name="name" type="text" required class="mt-1 w-full px-4 py-3 rounded-lg bg-slate-800 border border-slate-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ old('name') }}" />
                                @error('name')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="text-sm text-slate-300">Email</label>
                                <input name="email" type="email" required class="mt-1 w-full px-4 py-3 rounded-lg bg-slate-800 border border-slate-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ old('email') }}" />
                                @error('email')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="text-sm text-slate-300">Mobile Number (Required for tracking)</label>
                                <input name="mobile_number" type="tel" required class="mt-1 w-full px-4 py-3 rounded-lg bg-slate-800 border border-slate-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ old('mobile_number') }}" placeholder="+1234567890" />
                                @error('mobile_number')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="text-sm text-slate-300">Password</label>
                                <input name="password" type="password" required class="mt-1 w-full px-4 py-3 rounded-lg bg-slate-800 border border-slate-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500" />
                                @error('password')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="text-sm text-slate-300">Confirm Password</label>
                                <input name="password_confirmation" type="password" required class="mt-1 w-full px-4 py-3 rounded-lg bg-slate-800 border border-slate-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500" />
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="w-full py-3 rounded-lg bg-gradient-to-r from-blue-400 to-indigo-500 text-slate-900 font-semibold hover:opacity-90 transition">Create Account</button>
                            </div>
                        </form>

                        <p class="text-xs text-slate-500 mt-4">
                            By creating an account, you agree to our 
                            <a href="#" class="text-blue-400 underline">Terms of Service</a> and 
                            <a href="#" class="text-blue-400 underline">Privacy Policy</a>.
                        </p>
                        <p class="text-xs text-slate-500 mt-2">
                            Already have an account? 
                            <a href="{{ route('login') }}" class="text-blue-400 underline">Sign in here</a>.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>