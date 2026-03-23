@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold">My Profile</h1>
        <a href="{{ route('profile.edit') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
            Edit Profile
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Profile Card -->
        <div class="bg-white rounded-xl shadow-md p-6 text-center">
            <div class="w-24 h-24 bg-blue-500 rounded-full flex items-center justify-center text-white text-4xl font-bold mx-auto mb-4">
                {{ strtoupper($user->name[0]) }}
            </div>
            <h2 class="text-xl font-bold">{{ $user->name }}</h2>
            <p class="text-gray-500">{{ $user->email }}</p>
            <span class="inline-block mt-2 px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm">
                {{ ucfirst($user->role) }}
            </span>
        </div>

        <!-- Profile Info -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-md p-6">
            <h3 class="font-bold text-lg mb-4">Profile Information</h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-500 text-sm">Full Name</p>
                    <p class="font-medium">{{ $user->name }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Email</p>
                    <p class="font-medium">{{ $user->email }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Phone</p>
                    <p class="font-medium">{{ $user->phone ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Address</p>
                    <p class="font-medium">{{ $user->address ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">ID Card Number</p>
                    <p class="font-medium">{{ $user->id_card_number ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Driver License</p>
                    <p class="font-medium">{{ $user->driver_license ?? '-' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Bookings -->
    <div class="bg-white rounded-xl shadow-md p-6 mt-8">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-bold text-lg">Recent Bookings</h3>
            <a href="{{ route('bookings.index') }}" class="text-blue-600 hover:text-blue-700">View All</a>
        </div>

        @if($bookings->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="text-left text-gray-500 border-b">
                        <th class="pb-3">Booking Code</th>
                        <th class="pb-3">Car</th>
                        <th class="pb-3">Date</th>
                        <th class="pb-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $booking)
                    <tr class="border-b">
                        <td class="py-3">{{ $booking->booking_code }}</td>
                        <td class="py-3">{{ $booking->car->full_name }}</td>
                        <td class="py-3">{{ $booking->start_date->format('M d, Y') }}</td>
                        <td class="py-3">
                            <span class="px-2 py-1 rounded text-xs
                                {{ $booking->status === 'confirmed' ? 'bg-green-100 text-green-700' : '' }}
                                {{ $booking->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                {{ $booking->status === 'completed' ? 'bg-blue-100 text-blue-700' : '' }}
                                {{ $booking->status === 'cancelled' ? 'bg-red-100 text-red-700' : '' }}">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <p class="text-gray-500 text-center py-4">No bookings yet.</p>
        @endif
    </div>
</div>
@endsection
