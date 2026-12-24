@extends('layouts.app')

@section('title', 'Rooms Directory')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Rooms Directory</h1>
            <p class="text-sm text-slate-500 mt-1">Browse, filter, and manage all hotel rooms and live availability.</p>
        </div>
        <a href="{{ route('rooms.create') }}"
           class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition">
            + Add Room
        </a>
    </div>

    {{-- Live Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Rooms</p>
            <p class="text-3xl font-bold text-slate-900 mt-1">{{ $totalRooms }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Available Now</p>
            <p class="text-3xl font-bold text-emerald-600 mt-1">{{ $availableRooms }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Occupancy Rate</p>
            <p class="text-3xl font-bold text-indigo-600 mt-1">{{ $occupancyRate }}%</p>
        </div>
    </div>

    {{-- Search, Relational Filter & Sort Toolbar --}}
    <form method="GET" action="{{ route('rooms.index') }}"
          class="bg-white rounded-xl border border-slate-200 p-4 mb-6 shadow-sm">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
            <div class="md:col-span-4">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search room #, name, notes, or category..."
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
            </div>

            <div class="md:col-span-2">
                <select name="room_type_id"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-indigo-500 outline-none">
                    <option value="">All Room Types</option>
                    @foreach ($roomTypes as $type)
                        <option value="{{ $type->id }}" @selected((string) request('room_type_id') === (string) $type->id)>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <select name="status"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-indigo-500 outline-none">
                    <option value="">All Statuses</option>
                    <option value="available" @selected(request('status') === 'available')>Available</option>
                    <option value="occupied" @selected(request('status') === 'occupied')>Occupied</option>
                    <option value="maintenance" @selected(request('status') === 'maintenance')>Maintenance</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <select name="sort"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-indigo-500 outline-none">
                    <option value="latest" @selected(request('sort', 'latest') === 'latest')>Newest First</option>
                    <option value="room_asc" @selected(request('sort') === 'room_asc')>Room #: Asc</option>
                    <option value="room_desc" @selected(request('sort') === 'room_desc')>Room #: Desc</option>
                    <option value="floor_asc" @selected(request('sort') === 'floor_asc')>Floor: Low to High</option>
                    <option value="floor_desc" @selected(request('sort') === 'floor_desc')>Floor: High to Low</option>
                </select>
            </div>

            <div class="md:col-span-2 flex gap-2">
                <button type="submit"
                        class="flex-1 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium rounded-lg px-3 py-2 transition cursor-pointer">
                    Filter
                </button>
                @if (request()->hasAny(['search', 'room_type_id', 'status', 'sort']))
                    <a href="{{ route('rooms.index') }}"
                       class="px-3 py-2 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-100 text-sm font-medium">
                        Reset
                    </a>
                @endif
            </div>
        </div>
    </form>

    {{-- Rooms Data Table --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-3.5">Room #</th>
                        <th class="px-6 py-3.5">Room Name</th>
                        <th class="px-6 py-3.5">Room Type</th>
                        <th class="px-6 py-3.5">Rate / Night</th>
                        <th class="px-6 py-3.5">Floor</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    @forelse ($rooms as $room)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 font-bold text-slate-900">{{ $room->room_number }}</td>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-900">{{ $room->room_name }}</p>
                                @if ($room->notes)
                                    <p class="text-xs text-slate-500 mt-0.5 line-clamp-1">{{ $room->notes }}</p>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('room-types.show', $room->roomType) }}"
                                   class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-50 text-indigo-700 hover:bg-indigo-100">
                                    {{ $room->roomType->name }}
                                </a>
                            </td>
                            <td class="px-6 py-4 font-semibold text-emerald-700">
                                ${{ number_format($room->roomType->price_per_night, 2) }}
                            </td>
                            <td class="px-6 py-4 text-slate-600">Floor {{ $room->floor }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize
                                    {{ $room->status === 'available' ? 'bg-emerald-50 text-emerald-700' : ($room->status === 'occupied' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-700') }}">
                                    {{ $room->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('rooms.show', $room) }}"
                                   class="text-indigo-600 hover:text-indigo-800 font-medium">View</a>
                                <a href="{{ route('rooms.edit', $room) }}"
                                   class="text-amber-600 hover:text-amber-800 font-medium">Edit</a>
                                <form method="POST" action="{{ route('rooms.destroy', $room) }}"
                                      class="inline"
                                      onsubmit="return confirm('Delete Room {{ addslashes($room->room_number) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-rose-600 hover:text-rose-800 font-medium cursor-pointer">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                                No rooms found matching your filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($rooms->hasPages())
            <div class="px-6 py-4 border-t border-slate-200 bg-slate-50">
                {{ $rooms->links() }}
            </div>
        @endif
    </div>
@endsection