@extends('layouts.app')

@section('title', 'Room Types')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Room Types</h1>
            <p class="text-sm text-slate-500 mt-1">Manage room categories, nightly rates, and guest capacities.</p>
        </div>
        <a href="{{ route('room-types.create') }}"
           class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition">
            + Add Room Type
        </a>
    </div>

    {{-- Search, Filter & Sort Toolbar --}}
    <form method="GET" action="{{ route('room-types.index') }}"
          class="bg-white rounded-xl border border-slate-200 p-4 mb-6 shadow-sm">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
            <div class="md:col-span-5">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search by category name, bed type, or amenity..."
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
            </div>

            <div class="md:col-span-3">
                <select name="bed_type"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-indigo-500 outline-none">
                    <option value="">All Bed Types</option>
                    @foreach ($bedTypes as $bed)
                        <option value="{{ $bed }}" @selected(request('bed_type') === $bed)>
                            {{ $bed }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <select name="sort"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-indigo-500 outline-none">
                    <option value="latest" @selected(request('sort', 'latest') === 'latest')>Newest First</option>
                    <option value="price_asc" @selected(request('sort') === 'price_asc')>Price: Low to High</option>
                    <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: High to Low</option>
                    <option value="name_asc" @selected(request('sort') === 'name_asc')>Name: A to Z</option>
                </select>
            </div>

            <div class="md:col-span-2 flex gap-2">
                <button type="submit"
                        class="flex-1 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium rounded-lg px-3 py-2 transition cursor-pointer">
                    Filter
                </button>
                @if (request()->hasAny(['search', 'bed_type', 'sort']))
                    <a href="{{ route('room-types.index') }}"
                       class="px-3 py-2 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-100 text-sm font-medium">
                        Reset
                    </a>
                @endif
            </div>
        </div>
    </form>

    {{-- Data Table --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-3.5">ID</th>
                        <th class="px-6 py-3.5">Category</th>
                        <th class="px-6 py-3.5">Rate / Night</th>
                        <th class="px-6 py-3.5">Bed & Capacity</th>
                        <th class="px-6 py-3.5">Rooms</th>
                        <th class="px-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    @forelse ($roomTypes as $type)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 text-slate-500 font-medium">#{{ $type->id }}</td>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-900">{{ $type->name }}</p>
                                <p class="text-xs text-slate-500 mt-0.5 line-clamp-1">
                                    {{ $type->description ?: 'No description provided' }}
                                </p>
                            </td>
                            <td class="px-6 py-4 font-semibold text-emerald-700">
                                ${{ number_format($type->price_per_night, 2) }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-50 text-indigo-700">
                                    {{ $type->bed_type }}
                                </span>
                                <span class="text-xs text-slate-500 ml-1.5">
                                    Up to {{ $type->max_guests }} {{ Str::plural('guest', $type->max_guests) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                                    {{ $type->rooms_count }} {{ Str::plural('room', $type->rooms_count) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('room-types.show', $type) }}"
                                   class="text-indigo-600 hover:text-indigo-800 font-medium">View</a>
                                <a href="{{ route('room-types.edit', $type) }}"
                                   class="text-amber-600 hover:text-amber-800 font-medium">Edit</a>
                                <form method="POST" action="{{ route('room-types.destroy', $type) }}"
                                      class="inline"
                                      onsubmit="return confirm('Delete room type {{ addslashes($type->name) }}?');">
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
                            <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                                No room types found matching your criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($roomTypes->hasPages())
            <div class="px-6 py-4 border-t border-slate-200 bg-slate-50">
                {{ $roomTypes->links() }}
            </div>
        @endif
    </div>
@endsection