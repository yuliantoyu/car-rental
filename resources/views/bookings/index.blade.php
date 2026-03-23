@extends('layouts.app')

@section('title', 'My Bookings')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">My Bookings</h1>

    @if($bookings->count() > 0)
    <div class="space-y-4">
        @foreach($bookings as $booking)
        <div class="bg-white rounded-xl shadow-md p-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between">
                <div class="flex items-center space-x-4 mb-4 md:mb-0">
                    <div class="w-20 h-20 bg-gray-200 rounded-lg overflow-hidden flex-shrink-0">
                        @if($booking->car->image)
                        <img src="{{ asset('storage/' . $booking->car->image) }}" alt="{{ $booking->car->full_name }}" class="w-full h-full object-cover">
                        @else
                        <div class="w-full h-full flex items-center justify-center">
                            <i class="fas fa-car text-2xl text-gray-400"></i>
                        </div>
                        @endif
                    </div>
                    <div>
                        <h3 class="font-bold text-lg">{{ $booking->car->full_name }}</h3>
                        <p class="text-gray-500 text-sm">{{ $booking->booking_code }}</p>
                        <p class="text-gray-600">
                            {{ $booking->start_date->format('M d, Y') }} - {{ $booking->end_date->format('M d, Y') }}
                        </p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <span class="inline-block px-3 py-1 rounded-full text-sm font-medium
                            {{ $booking->status === 'confirmed' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $booking->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                            {{ $booking->status === 'completed' ? 'bg-blue-100 text-blue-700' : '' }}
                            {{ $booking->status === 'cancelled' ? 'bg-red-100 text-red-700' : '' }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                        <p class="font-bold text-lg mt-1">${{ number_format($booking->total_price, 2) }}</p>
                    </div>
                    <a href="{{ route('bookings.show', $booking) }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition">
                        Details
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $bookings->links() }}
    </div>
    @else
    <div class="bg-white rounded-xl shadow-md p-12 text-center">
        <i class="fas fa-calendar-alt text-6xl text-gray-300 mb-4"></i>
        <h3 class="text-xl font-bold text-gray-800 mb-2">No bookings yet</h3>
        <p class="text-gray-600 mb-6">Start by browsing our available cars.</p>
        <a href="{{ route('cars.index') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
            Browse Cars
        </a>
    </div>
    @endif
</div>
@endsection
