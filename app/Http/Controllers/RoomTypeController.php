<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRoomTypeRequest;
use App\Http\Requests\UpdateRoomTypeRequest;
use App\Models\RoomType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoomTypeController extends Controller
{
    public function index(Request $request): View
    {
        $query = RoomType::withCount('rooms');

        // 1. Search by name, bed type, or description
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('bed_type', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // 2. Filter by bed type
        if ($request->filled('bed_type')) {
            $query->where('bed_type', $request->input('bed_type'));
        }

        // 3. Whitelisted sorting (never pass raw user input directly into orderBy!)
        match ($request->input('sort')) {
            'price_asc'  => $query->orderBy('price_per_night', 'asc'),
            'price_desc' => $query->orderBy('price_per_night', 'desc'),
            'name_asc'   => $query->orderBy('name', 'asc'),
            default      => $query->latest(),
        };

        // withQueryString() keeps search/filter/sort active when clicking Page 2
        $roomTypes = $query->paginate(8)->withQueryString();

        // Populate bed type filter dropdown dynamically from existing records
        $bedTypes = RoomType::query()
            ->select('bed_type')
            ->distinct()
            ->orderBy('bed_type')
            ->pluck('bed_type');

        return view('room_types.index', compact('roomTypes', 'bedTypes'));
    }

    public function create(): View
    {
        return view('room_types.create');
    }

    public function store(StoreRoomTypeRequest $request): RedirectResponse
    {
        RoomType::create($request->validated());

        return redirect()
            ->route('room-types.index')
            ->with('success', 'Room type created successfully.');
    }

    public function show(RoomType $roomType): View
    {
        // Load all physical rooms belonging to this category, ordered by room number
        $roomType->load(['rooms' => fn ($q) => $q->orderBy('room_number')]);

        return view('room_types.show', compact('roomType'));
    }

    public function edit(RoomType $roomType): View
    {
        return view('room_types.edit', compact('roomType'));
    }

    public function update(UpdateRoomTypeRequest $request, RoomType $roomType): RedirectResponse
    {
        $roomType->update($request->validated());

        return redirect()
            ->route('room-types.index')
            ->with('success', 'Room type updated successfully.');
    }

    public function destroy(RoomType $roomType): RedirectResponse
    {
        // Respect our foreign key RESTRICT rule gracefully before MySQL throws an error
        if ($roomType->rooms()->exists()) {
            $count = $roomType->rooms()->count();

            return redirect()
                ->route('room-types.index')
                ->with('error', "Cannot delete \"{$roomType->name}\" because {$count} room(s) are still assigned to it.");
        }

        $roomType->delete();

        return redirect()
            ->route('room-types.index')
            ->with('success', 'Room type deleted successfully.');
    }
}