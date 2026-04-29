@extends('layouts.app')

@section('header', 'Edit Vehicle')

@section('content')
<div class="max-w-2xl mx-auto bg-slate-800 rounded-xl border border-slate-700 overflow-hidden">
    <div class="p-6">
        <form action="{{ route('vehicles.update', $vehicle->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">License Plate</label>
                    <input type="text" name="license_plate" value="{{ old('license_plate', $vehicle->license_plate) }}" required class="w-full bg-slate-900 border border-slate-700 text-white rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 focus:outline-none placeholder-slate-500">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Model</label>
                    <input type="text" name="model" value="{{ old('model', $vehicle->model) }}" class="w-full bg-slate-900 border border-slate-700 text-white rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 focus:outline-none placeholder-slate-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Assign Driver (Optional)</label>
                    <select name="user_id" class="w-full bg-slate-900 border border-slate-700 text-white rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        <option value="">-- Select a registered driver --</option>
                        @foreach($drivers as $driver)
                            <option value="{{ $driver->id }}" {{ old('user_id', $vehicle->user_id) == $driver->id ? 'selected' : '' }}>{{ $driver->name }} ({{ $driver->mobile_number }})</option>
                        @endforeach
                    </select>
                    <p class="text-slate-500 text-xs mt-1">
                        @if($vehicle->user)
                            Currently assigned to: <span class="text-indigo-300">{{ $vehicle->user->name }}</span> ({{ $vehicle->user->mobile_number }})
                        @else
                            No driver currently assigned. Select a driver to link this vehicle.
                        @endif
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Device Token (Optional)</label>
                    <input type="text" name="device_token" value="{{ old('device_token', $vehicle->device_token) }}" class="w-full bg-slate-900 border border-slate-700 text-white rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 focus:outline-none placeholder-slate-500">
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
                <a href="{{ route('vehicles.index') }}" class="px-5 py-2.5 rounded-lg text-slate-300 hover:bg-slate-700 transition-colors">Cancel</a>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white font-medium transition-colors">Update Vehicle</button>
            </div>
        </form>
    </div>
</div>
@endsection
