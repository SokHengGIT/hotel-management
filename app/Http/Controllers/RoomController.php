<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRoomRequest;
use App\Http\Requests\UpdateRoomRequest;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(Request $request): View
    {
        // Eager load parent roomType to avoid the N+1 query bug
        $query = Room::with('roomType');

        // 1. Search by room number, room name, notes, OR parent category name
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('room_number', 'like', "%{$search}%")
                  ->orWhere('room_name', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%")
                  ->orWhereHas('roomType', function ($typeQuery) use ($search) {
                      $typeQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // 2. Filter by parent Room Type (foreign key)
        if ($request->filled('room_type_id')) {
            $query->where('room_type_id', $request->integer('room_type_id'));
        }

        // 3. Filter by operational status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // 4. Whitelisted sorting
        match ($request->input('sort')) {
            'room_asc'   => $query->orderBy('room_number', 'asc'),
            'room_desc'  => $query->orderBy('room_number', 'desc'),
            'floor_asc'  => $query->orderBy('floor', 'asc')->orderBy('room_number', 'asc'),
            'floor_desc' => $query->orderBy('floor', 'desc')->orderBy('room_number', 'asc'),
            default      => $query->latest(),
        };

        $rooms = $query->paginate(8)->withQueryString();
        $roomTypes = RoomType::orderBy('name')->get(['id', 'name']);

        // Accurate live stats for the directory header cards (no broken decimals!)
        $totalRooms = Room::count();
        $availableRooms = Room::where('status', 'available')->count();
        $occupiedRooms = Room::where('status', 'occupied')->count();
        $occupancyRate = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100, 1) : 0;

        return view('rooms.index', compact(
            'rooms',
            'roomTypes',
            'totalRooms',
            'availableRooms',
            'occupancyRate'
        ));
    }

    public function create(): View
    {
        $roomTypes = RoomType::orderBy('name')->get();

        return view('rooms.create', compact('roomTypes'));
    }

    public function store(StoreRoomRequest $request): RedirectResponse
    {
        Room::create($request->validated());

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Room created successfully.');
    }

    public function show(Room $room): View
    {
        $room->load('roomType');

        return view('rooms.show', compact('room'));
    }

    public function edit(Room $room): View
    {
        $roomTypes = RoomType::orderBy('name')->get();

        return view('rooms.edit', compact('room', 'roomTypes'));
    }

    public function update(UpdateRoomRequest $request, Room $room): RedirectResponse
    {
        $room->update($request->validated());

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Room updated successfully.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        $room->delete();

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Room deleted successfully.');
    }
}