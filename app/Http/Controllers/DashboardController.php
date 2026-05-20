<?php

namespace App\Http\Controllers\Tamu;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        // Booking aktif (pending / confirmed / checked_in)
        $activeBookings = $user->activeBookings()
                               ->with('room')
                               ->latest()
                               ->take(3)
                               ->get();

        // Total ringkasan
        $stats = [
            'total_bookings'   => $user->bookings()->count(),
            'active_bookings'  => $user->activeBookings()->count(),
            'completed'        => $user->bookings()->where('status', 'checked_out')->count(),
            'available_rooms'  => Room::available()->count(),
        ];

        return view('tamu.dashboard', compact('activeBookings', 'stats'));
    }
}