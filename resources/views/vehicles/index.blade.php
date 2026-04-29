@extends('layouts.app')

@section('header', 'Vehicles')

@section('content')
<div class="bg-slate-800 rounded-xl border border-slate-700 overflow-hidden">
    <div class="p-4 border-b border-slate-700 flex justify-between items-center">
        <h3 class="font-semibold text-slate-300">Vehicle Fleet</h3>
        <a href="{{ route('vehicles.create') }}" class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-lg text-sm transition-colors flex items-center">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add Vehicle
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-slate-400">
            <thead class="bg-slate-700/50 text-slate-200 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3">License Plate</th>
                    <th class="px-6 py-3">Model</th>
                    <th class="px-6 py-3">Driver Name</th>
                    <th class="px-6 py-3">Assigned Driver</th>
                    <th class="px-6 py-3">Mobile No.</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700">
                @forelse($vehicles as $vehicle)
                    <tr class="hover:bg-slate-700/20 transition-colors">
                        <td class="px-6 py-4 font-medium text-white">{{ $vehicle->license_plate }}</td>
                        <td class="px-6 py-4">{{ $vehicle->model }}</td>
                        <td class="px-6 py-4">{{ $vehicle->driver_name }}</td>
                        <td class="px-6 py-4">
                            @if($vehicle->user)
                                <div class="flex items-center">
                                    <span class="px-2 py-1 rounded bg-indigo-500/10 text-indigo-400 text-xs mr-2">Linked</span>
                                    {{ $vehicle->user->name }}
                                    @if($vehicle->user->email)
                                        <span class="text-slate-500 text-xs ml-2">({{ $vehicle->user->email }})</span>
                                    @endif
                                </div>
                            @else
                                <span class="text-slate-500">Not assigned</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            {{ $vehicle->mobile_number ?? '-' }}
                            @if($vehicle->user && $vehicle->user->mobile_number)
                                <div class="text-xs text-slate-500">from driver</div>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <!-- Helper method could check latest location interaction -->
                            <span class="px-2 py-1 rounded bg-emerald-500/10 text-emerald-400 text-xs">Active</span>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('vehicles.show', $vehicle->id) }}" class="text-indigo-400 hover:text-indigo-300">History</a>
                            <a href="{{ route('vehicles.edit', $vehicle->id) }}" class="text-slate-400 hover:text-white">Edit</a>
                            <form action="{{ route('vehicles.destroy', $vehicle->id) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-300" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-500">No vehicles found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
