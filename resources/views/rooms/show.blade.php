@extends('layouts.app')

@section('title', 'Room ' . $room->room_number)

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <a href="{{ route('rooms.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                    &larr; Back to Rooms Directory
                </a>
                <h1 class="text-2xl font-bold text-slate-900 mt-2">
                    Room {{ $room->room_number }} — {{ $room->room_name }}
                </h1>
            </div>
            <a href="{{ route('rooms.edit', $room) }}"
               class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold transition">
                Edit Room
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 pb-6 border-b border-slate-200">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Status</p>
                    <span class="inline-flex items-center mt-2 px-3 py-1 rounded-full text-xs font-semibold capitalize
                        {{ $room->status === 'available' ? 'bg-emerald-50 text-emerald-700' : ($room->status === 'occupied' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-700') }}">
                        {{ $room->status }}
                    </span>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Floor</p>
                    <p class="text-lg font-semibold text-slate-900 mt-1">Floor {{ $room->floor }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Nightly Rate</p>
                    <p class="text-2xl font-bold text-emerald-700 mt-1">
                        ${{ number_format($room->roomType->price_per_night, 2) }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pb-6 border-b border-slate-200">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Room Category</p>
                    <a href="{{ route('room-types.show', $room->roomType) }}"
                       class="inline-block text-base font-semibold text-indigo-600 hover:text-indigo-800 mt-1">
                        {{ $room->roomType->name }} &rarr;
                    </a>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Bed & Capacity</p>
                    <p class="text-sm font-medium text-slate-800 mt-1">
                        {{ $room->roomType->bed_type }} &middot; Up to {{ $room->roomType->max_guests }} {{ Str::plural('guest', $room->roomType->max_guests) }}
                    </p>
                </div>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Housekeeping / Notes</p>
                <p class="text-sm text-slate-700 leading-relaxed">
                    {{ $room->notes ?: 'No special notes recorded for this room.' }}
                </p>
            </div>
        </div>
    </div>
@endsection