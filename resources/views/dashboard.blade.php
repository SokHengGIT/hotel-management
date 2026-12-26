@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    {{-- Header Banner --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Hotel Operations Overview</h1>
            <p class="text-sm text-slate-500 mt-1">
                Signed in as <strong>{{ Auth::user()->name }}</strong> &middot; Live inventory & occupancy status
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('room-types.create') }}"
               class="px-4 py-2.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold transition">
                + Room Type
            </a>
            <a href="{{ route('rooms.create') }}"
               class="px-4 py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition">
                + Add Room
            </a>
        </div>
    </div>

    {{-- Top KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Rooms</p>
            <p class="text-3xl font-bold text-slate-900 mt-1">{{ $totalRooms }}</p>
            <p class="text-xs text-slate-500 mt-2">Across {{ $totalRoomTypes }} room categories</p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Available Now</p>
            <p class="text-3xl font-bold text-emerald-600 mt-1">{{ $availableRooms }}</p>
            <p class="text-xs text-slate-500 mt-2">Ready for immediate check-in</p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Occupancy Rate</p>
            <p class="text-3xl font-bold text-indigo-600 mt-1">{{ $occupancyRate }}%</p>
            <p class="text-xs text-slate-500 mt-2">
                {{ $occupiedRooms }} occupied &middot; {{ $maintenanceRooms }} maintenance
            </p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Avg. Nightly Rate</p>
            <p class="text-3xl font-bold text-slate-900 mt-1">${{ number_format($avgNightlyRate, 2) }}</p>
            <p class="text-xs text-slate-500 mt-2">Mean rate across categories</p>
        </div>
    </div>

    {{-- Bottom Two-Column Relational Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Category Breakdown Table --}}
        <div class="lg:col-span-7 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Inventory by Room Type</h2>
                <a href="{{ route('room-types.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                    Manage All &rarr;
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <th class="px-6 py-3">Category</th>
                            <th class="px-6 py-3">Rate</th>
                            <th class="px-6 py-3 text-center">Total</th>
                            <th class="px-6 py-3 text-center">Available</th>
                            <th class="px-6 py-3 text-center">Occupied</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($categoryBreakdown as $type)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-3.5 font-semibold text-slate-900">
                                    <a href="{{ route('room-types.show', $type) }}" class="hover:text-indigo-600">
                                        {{ $type->name }}
                                    </a>
                                </td>
                                <td class="px-6 py-3.5 text-emerald-700 font-medium">
                                    ${{ number_format($type->price_per_night, 2) }}
                                </td>
                                <td class="px-6 py-3.5 text-center font-semibold text-slate-700">
                                    {{ $type->rooms_count }}
                                </td>
                                <td class="px-6 py-3.5 text-center text-emerald-600 font-semibold">
                                    {{ $type->available_rooms_count }}
                                </td>
                                <td class="px-6 py-3.5 text-center text-amber-600 font-semibold">
                                    {{ $type->occupied_rooms_count }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                                    No room types added yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Recently Added Rooms --}}
        <div class="lg:col-span-5 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Recently Added Rooms</h2>
                <a href="{{ route('rooms.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                    View Directory &rarr;
                </a>
            </div>
            <div class="divide-y divide-slate-200">
                @forelse ($recentRooms as $room)
                    <a href="{{ route('rooms.show', $room) }}"
                       class="px-6 py-3.5 flex items-center justify-between hover:bg-slate-50 transition">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">
                                Room {{ $room->room_number }} &middot; {{ $room->room_name }}
                            </p>
                            <p class="text-xs text-slate-500 mt-0.5">
                                {{ $room->roomType->name }} &middot; Floor {{ $room->floor }}
                            </p>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize
                            {{ $room->status === 'available' ? 'bg-emerald-50 text-emerald-700' : ($room->status === 'occupied' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-700') }}">
                            {{ $room->status }}
                        </span>
                    </a>
                @empty
                    <div class="px-6 py-8 text-center text-sm text-slate-500">
                        No rooms added yet.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection