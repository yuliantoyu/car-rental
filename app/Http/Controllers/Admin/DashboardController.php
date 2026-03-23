<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Booking;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCars = Car::count();
        $availableCars = Car::where('status', 'available')->count();
        $rentedCars = Car::where('status', 'rented')->count();
        
        $totalBookings = Booking::count();
        $pendingBookings = Booking::where('status', 'pending')->count();
        $confirmedBookings = Booking::where('status', 'confirmed')->count();
        $completedBookings = Booking::where('status', 'completed')->count();
        
        $totalRevenue = Booking::whereHas('payment', function($q) {
            $q->where('status', 'paid');
        })->sum('total_price');
        
        $totalUsers = User::where('role', 'customer')->count();
        
        $recentBookings = Booking::with(['user', 'car'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalCars', 'availableCars', 'rentedCars',
            'totalBookings', 'pendingBookings', 'confirmedBookings', 'completedBookings',
            'totalRevenue', 'totalUsers', 'recentBookings'
        ));
    }
}
