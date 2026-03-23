@extends('layouts.admin')

@section('page-title', 'Booking Details')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center mb-6">
        <a href="{{ route('admin.bookings.index') }}" class="mr-4 text-gray-600 hover:text-gray-800">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="text-2xl font-bold">Booking {{ $booking->booking_code }}</h1>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6 mb-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <p class="text-gray-500 text-sm">Booking Code</p>
                <p class="text-2xl font-bold">{{ $booking->booking_code }}</p>
            </div>
            <form action="{{ route('admin.bookings.update-status', $booking) }}" method="POST">
                @csrf
                <select name="status" onchange="this.form.submit()" class="border rounded-lg px-4 py-2">
                    <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Customer Info -->
            <div>
                <h3 class="font-bold text-lg mb-4">Customer Information</h3>
                <div class="space-y-2">
                    <p><span class="text-gray-500">Name:</span> {{ $booking->user->name }}</p>
                    <p><span class="text-gray-500">Email:</span> {{ $booking->user->email }}</p>
                    <p><span class="text-gray-500">Phone:</span> {{ $booking->user->phone ?? '-' }}</p>
                </div>
            </div>

            <!-- Car Info -->
            <div>
                <h3 class="font-bold text-lg mb-4">Car Information</h3>
                <div class="flex items-center space-x-4">
                    <div class="w-20 h-16 bg-gray-200 rounded overflow-hidden">
                        @if($booking->car->image)
                        <img src="{{ asset('storage/' . $booking->car->image) }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                    <div>
                        <p class="font-bold">{{ $booking->car->full_name }}</p>
                        <p class="text-gray-500">{{ $booking->car->plate_number }}</p>
                    </div>
                </div>
            </div>

            <!-- Booking Details -->
            <div>
                <h3 class="font-bold text-lg mb-4">Booking Details</h3>
                <div class="space-y-2">
                    <p><span class="text-gray-500">Start Date:</span> {{ $booking->start_date->format('F d, Y') }}</p>
                    <p><span class="text-gray-500">End Date:</span> {{ $booking->end_date->format('F d, Y') }}</p>
                    <p><span class="text-gray-500">Duration:</span> {{ $booking->duration_in_days }} days</p>
                </div>
            </div>

            <!-- Payment Info -->
            <div>
                <h3 class="font-bold text-lg mb-4">Payment Information</h3>
                <div class="space-y-2">
                    <p><span class="text-gray-500">Method:</span> {{ $booking->payment->payment_method ?? '-' }}</p>
                    <p><span class="text-gray-500">Status:</span> 
                        <span class="{{ $booking->payment->status == 'paid' ? 'text-green-600' : 'text-yellow-600' }}">
                            {{ ucfirst($booking->payment->status ?? 'pending') }}
                        </span>
                    </p>
                    <p class="text-xl font-bold"><span class="text-gray-500">Total:</span> ${{ number_format($booking->total_price, 2) }}</p>
                </div>
            </div>
        </div>

        @if($booking->notes)
        <div class="mt-6 pt-6 border-t">
            <h3 class="font-bold text-lg mb-2">Notes</h3>
            <p class="text-gray-600">{{ $booking->notes }}</p>
        </div>
        @endif

        <div class="mt-6 pt-6 border-t flex space-x-4">
            @if($booking->status === 'pending')
            <form action="{{ route('admin.bookings.confirm', $booking) }}" method="POST">
                @csrf
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">Confirm</button>
            </form>
            @endif
            @if($booking->status === 'confirmed')
            <form action="{{ route('admin.bookings.complete', $booking) }}" method="POST">
                @csrf
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Complete</button>
            </form>
            @endif
            @if(in_array($booking->status, ['pending', 'confirmed']))
            <form action="{{ route('admin.bookings.cancel', $booking) }}" method="POST" onsubmit="return confirm('Cancel this booking?')">
                @csrf
                <button type="submit" class="bg-red-100 text-red-600 px-4 py-2 rounded-lg hover:bg-red-200">Cancel</button>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection
