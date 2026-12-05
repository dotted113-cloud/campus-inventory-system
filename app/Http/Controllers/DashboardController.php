<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Borrowing;
use App\Models\Item;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $announcements = Announcement::where('is_active', true)->latest()->get();

        $stats = [
            'total_items' => Item::count(),
            'available_stock' => Item::sum('stock'),
            'active_borrowings' => $user->isAdmin()
                ? Borrowing::where('status', 'approved')->count()
                : $user->borrowings()->where('status', 'approved')->count(),
            'pending_requests' => $user->isAdmin()
                ? Borrowing::where('status', 'pending')->count()
                : $user->borrowings()->where('status', 'pending')->count(),
            'total_members' => User::where('role', 'member')->count(),
        ];

        $recentBorrowings = ($user->isAdmin() ? Borrowing::query() : $user->borrowings())
            ->with(['user', 'item'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('announcements', 'stats', 'recentBorrowings'));
    }
}