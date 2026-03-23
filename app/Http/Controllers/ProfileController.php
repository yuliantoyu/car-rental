<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $bookings = Booking::with('car')
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('profile.index', compact('user', 'bookings'));
    }

    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'id_card_number' => 'nullable|string|max:50',
            'driver_license' => 'nullable|string|max:50',
        ]);

        $user->update($request->only([
            'name', 'phone', 'address', 'id_card_number', 'driver_license'
        ]));

        return redirect()->route('profile.index')
            ->with('success', 'Profile updated successfully.');
    }
}
