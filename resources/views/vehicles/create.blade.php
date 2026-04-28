@extends('layouts.app')

@section('header', 'Add Vehicle')

@section('content')
<div class="max-w-2xl mx-auto bg-slate-800 rounded-xl border border-slate-700 overflow-hidden">
    <div class="p-6">
        <form action="{{ route('vehicles.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">License Plate</label>
                    <input type="text" name="license_plate" required class="w-full bg-slate-900 border border-slate-700 text-white rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 focus:outline-none placeholder-slate-500" placeholder="e.g. ABC-123">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Model</label>
                    <input type="text" name="model" class="w-full bg-slate-900 border border-slate-700 text-white rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 focus:outline-none placeholder-slate-500" placeholder="e.g. Toyota Hiace">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Driver Name</label>
                    <input type="text" name="driver_name" class="w-full bg-slate-900 border border-slate-700 text-white rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 focus:outline-none placeholder-slate-500" placeholder="e.g. John Doe">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Mobile Number</label>
                    <input type="text" name="mobile_number" class="w-full bg-slate-900 border border-slate-700 text-white rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 focus:outline-none placeholder-slate-500" placeholder="e.g. +977-9812345678">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Device Token (Optional)</label>
                    <input type="text" name="device_token" class="w-full bg-slate-900 border border-slate-700 text-white rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 focus:outline-none placeholder-slate-500" placeholder="Unique ID for device auth">
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
                <a href="{{ route('vehicles.index') }}" class="px-5 py-2.5 rounded-lg text-slate-300 hover:bg-slate-700 transition-colors">Cancel</a>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white font-medium transition-colors">Save Vehicle</button>
            </div>
        </form>
    </div>
</div>
@endsection
