@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Cars</p>
                <p class="text-3xl font-bold">{{ $totalCars }}</p>
                <p class="text-green-500 text-sm mt-1">{{ $availableCars }} available</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                <i class="fas fa-car text-xl text-blue-600"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Bookings</p>
                <p class="text-3xl font-bold">{{ $totalBookings }}</p>
                <p class="text-yellow-500 text-sm mt-1">{{ $pendingBookings }} pending</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                <i class="fas fa-calendar-check text-xl text-green-600"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Revenue</p>
                <p class="text-3xl font-bold">${{ number_format($totalRevenue, 0) }}</p>
            </div>
            <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                <i class="fas fa-dollar-sign text-xl text-yellow-600"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Users</p>
                <p class="text-3xl font-bold">{{ $totalUsers }}</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                <i class="fas fa-users text-xl text-purple-600"></i>
            </div>
        </div>
    </div>
</div>

<!-- Status Overview -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-md p-6">
        <h3 class="font-bold text-lg mb-4">Booking Status</h3>
        <div class="space-y-3">
            <div class="flex justify-between items-center">
                <span class="flex items-center"><span class="w-3 h-3 bg-yellow-500 rounded-full mr-2"></span> Pending</span>
                <span class="font-bold">{{ $pendingBookings }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="flex items-center"><span class="w-3 h-3 bg-green-500 rounded-full mr-2"></span> Confirmed</span>
                <span class="font-bold">{{ $confirmedBookings }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="flex items-center"><span class="w-3 h-3 bg-blue-500 rounded-full mr-2"></span> Completed</span>
                <span class="font-bold">{{ $completedBookings }}</span>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6">
        <h3 class="font-bold text-lg mb-4">Car Status</h3>
        <div class="space-y-3">
            <div class="flex justify-between items-center">
                <span class="flex items-center"><span class="w-3 h-3 bg-green-500 rounded-full mr-2"></span> Available</span>
                <span class="font-bold">{{ $availableCars }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="flex items-center"><span class="w-3 h-3 bg-red-500 rounded-full mr-2"></span> Rented</span>
                <span class="font-bold">{{ $rentedCars }}</span>
            </div>
        </div>
    </div>
</div>

<!-- Recent Bookings -->
<div class="bg-white rounded-xl shadow-md p-6">
    <div class="flex justify-between items-center mb-4">
        <h3 class="font-bold text-lg">Recent Bookings</h3>
        <a href="{{ route('admin.bookings.index') }}" class="text-blue-600 hover:text-blue-700 text-sm">View All</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="text-left text-gray-500 border-b">
                    <th class="pb-3">Code</th>
                    <th class="pb-3">Customer</th>
                    <th class="pb-3">Car</th>
                    <th class="pb-3">Date</th>
                    <th class="pb-3">Status</th>
                    <th class="pb-3">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentBookings as $booking)
                <tr class="border-b hover:bg-gray-50">
                    <td class="py-3 font-medium">{{ $booking->booking_code }}</td>
                    <td class="py-3">{{ $booking->user->name }}</td>
                    <td class="py-3">{{ $booking->car->full_name }}</td>
                    <td class="py-3">{{ $booking->start_date->format('M d') }}</td>
                    <td class="py-3">
                        <span class="px-2 py-1 rounded text-xs
                            {{ $booking->status === 'confirmed' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $booking->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                            {{ $booking->status === 'completed' ? 'bg-blue-100 text-blue-700' : '' }}
                            {{ $booking->status === 'cancelled' ? 'bg-red-100 text-red-700' : '' }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </td>
                    <td class="py-3 font-bold">${{ number_format($booking->total_price, 0) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
