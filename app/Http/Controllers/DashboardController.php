<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalRooms = Room::count();
        $availableRooms = Room::where('status', 'available')->count();
        $occupiedRooms = Room::where('status', 'occupied')->count();
        $maintenanceRooms = Room::where('status', 'maintenance')->count();
        $totalRoomTypes = RoomType::count();

        $occupancyRate = $totalRooms > 0
            ? round(($occupiedRooms / $totalRooms) * 100, 1)
            : 0;

        $avgNightlyRate = (float) (RoomType::avg('price_per_night') ?? 0);

        // Single query breakdown per room category
        $categoryBreakdown = RoomType::withCount([
            'rooms',
            'rooms as available_rooms_count' => fn ($q) => $q->where('status', 'available'),
            'rooms as occupied_rooms_count' => fn ($q) => $q->where('status', 'occupied'),
        ])->orderBy('price_per_night')->get();

        // 5 most recently added rooms with their parent category eager loaded
        $recentRooms = Room::with('roomType')->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalRooms',
            'availableRooms',
            'occupiedRooms',
            'maintenanceRooms',
            'totalRoomTypes',
            'occupancyRate',
            'avgNightlyRate',
            'categoryBreakdown',
            'recentRooms'
        ));
    }
}