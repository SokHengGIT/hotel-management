@extends('layouts.app')

@section('title', $roomType->name)

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <a href="{{ route('room-types.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                    &larr; Back to Room Types
                </a>
                <h1 class="text-2xl font-bold text-slate-900 mt-2">{{ $roomType->name }}</h1>
            </div>
            <a href="{{ route('room-types.edit', $roomType) }}"
               class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold transition">
                Edit Category
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm mb-6">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 pb-6 border-b border-slate-200">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Nightly Rate</p>
                    <p class="text-2xl font-bold text-emerald-700 mt-1">${{ number_format($roomType->price_per_night, 2) }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Bed Configuration</p>
                    <p class="text-lg font-semibold text-slate-900 mt-1">{{ $roomType->bed_type }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Max Occupancy</p>
                    <p class="text-lg font-semibold text-slate-900 mt-1">
                        {{ $roomType->max_guests }} {{ Str::plural('Guest', $roomType->max_guests) }}
                    </p>
                </div>
            </div>
            <div class="pt-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Description</p>
                <p class="text-sm text-slate-700 leading-relaxed">
                    {{ $roomType->description ?: 'No description provided for this room category.' }}
                </p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">
                    Assigned Rooms ({{ $roomType->rooms->count() }})
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <th class="px-6 py-3">Room #</th>
                            <th class="px-6 py-3">Room Name</th>
                            <th class="px-6 py-3">Floor</th>
                            <th class="px-6 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($roomType->rooms as $room)
                            <tr>
                                <td class="px-6 py-3.5 font-semibold text-slate-900">{{ $room->room_number }}</td>
                                <td class="px-6 py-3.5 text-slate-700">{{ $room->room_name }}</td>
                                <td class="px-6 py-3.5 text-slate-600">Floor {{ $room->floor }}</td>
                                <td class="px-6 py-3.5">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize
                                        {{ $room->status === 'available' ? 'bg-emerald-50 text-emerald-700' : ($room->status === 'occupied' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-700') }}">
                                        {{ $room->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-slate-500">
                                    No physical rooms are assigned to this category yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection