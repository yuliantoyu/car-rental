@extends('layouts.app')

@section('title', 'Booking ' . $booking->booking_code)

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Booking Details</h1>

    <div class="bg-white rounded-xl shadow-md p-6 mb-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <p class="text-gray-500 text-sm">Booking Code</p>
                <p class="text-2xl font-bold">{{ $booking->booking_code }}</p>
            </div>
            <span class="px-4 py-2 rounded-full text-sm font-medium
                {{ $booking->status === 'confirmed' ? 'bg-green-100 text-green-700' : '' }}
                {{ $booking->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                {{ $booking->status === 'completed' ? 'bg-blue-100 text-blue-700' : '' }}
                {{ $booking->status === 'cancelled' ? 'bg-red-100 text-red-700' : '' }}">
                {{ ucfirst($booking->status) }}
            </span>
        </div>

        <!-- Car Info -->
        <div class="flex items-center space-x-4 border-b pb-6 mb-6">
            <div class="w-32 h-24 bg-gray-200 rounded-lg overflow-hidden flex-shrink-0">
                @if($booking->car->image)
                <img src="{{ asset('storage/' . $booking->car->image) }}" alt="{{ $booking->car->full_name }}" class="w-full h-full object-cover">
                @else
                <div class="w-full h-full flex items-center justify-center">
                    <i class="fas fa-car text-3xl text-gray-400"></i>
                </div>
                @endif
            </div>
            <div>
                <h3 class="font-bold text-lg">{{ $booking->car->full_name }}</h3>
                <p class="text-gray-500">{{ $booking->car->category->name }}</p>
                <p class="text-gray-600">{{ $booking->car->plate_number }}</p>
            </div>
        </div>

        <!-- Booking Details -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <p class="text-gray-500 text-sm">Start Date</p>
                <p class="font-semibold">{{ $booking->start_date->format('F d, Y') }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-sm">End Date</p>
                <p class="font-semibold">{{ $booking->end_date->format('F d, Y') }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Duration</p>
                <p class="font-semibold">{{ $booking->duration_in_days }} days</p>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Price per Day</p>
                <p class="font-semibold">${{ number_format($booking->car->price_per_day, 2) }}</p>
            </div>
        </div>

        @if($booking->notes)
        <div class="mb-6">
            <p class="text-gray-500 text-sm">Notes</p>
            <p class="font-semibold">{{ $booking->notes }}</p>
        </div>
        @endif

        <!-- Payment Info -->
        <div class="bg-gray-50 rounded-lg p-4 mb-6">
            <div class="flex justify-between items-center">
                <span class="text-lg font-bold">Total Amount</span>
                <span class="text-2xl font-bold text-blue-600">${{ number_format($booking->total_price, 2) }}</span>
            </div>
            @if($booking->payment)
            <div class="flex justify-between items-center mt-2 text-sm">
                <span class="text-gray-600">Payment Status:</span>
                <span class="font-medium {{ $booking->payment->status === 'paid' ? 'text-green-600' : 'text-yellow-600' }}">
                    {{ ucfirst($booking->payment->status) }}
                </span>
            </div>
            @endif
        </div>

        <!-- Actions -->
        <div class="flex space-x-4">
            @if(in_array($booking->status, ['pending', 'confirmed']))
            <form action="{{ route('bookings.cancel', $booking) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this booking?')">
                @csrf
                <button type="submit" class="bg-red-100 text-red-600 px-6 py-3 rounded-lg hover:bg-red-200 transition">
                    Cancel Booking
                </button>
            </form>
            @endif

            @if($booking->status === 'completed' && !$booking->review)
            <a href="#review-form" class="bg-yellow-100 text-yellow-700 px-6 py-3 rounded-lg hover:bg-yellow-200 transition">
                Write Review
            </a>
            @endif
        </div>
    </div>

    <!-- Review Form -->
    @if($booking->status === 'completed' && !$booking->review)
    <div id="review-form" class="bg-white rounded-xl shadow-md p-6">
        <h2 class="text-xl font-bold mb-4">Write a Review</h2>
        <form action="{{ route('reviews.store', $booking) }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Rating</label>
                <div class="flex space-x-2">
                    @for($i = 1; $i <= 5; $i++)
                    <button type="button" onclick="setRating({{ $i }})" class="text-3xl text-gray-300 hover:text-yellow-500 focus:text-yellow-500 transition" id="star-{{ $i }}">
                        <i class="fas fa-star"></i>
                    </button>
                    @endfor
                </div>
                <input type="hidden" name="rating" id="rating-input" value="5">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Comment</label>
                <textarea name="comment" rows="4" class="w-full border rounded-lg px-4 py-3" placeholder="Share your experience..."></textarea>
            </div>
            <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                Submit Review
            </button>
        </form>
    </div>
    @endif
</div>

@push('scripts')
<script>
function setRating(rating) {
    document.getElementById('rating-input').value = rating;
    for (let i = 1; i <= 5; i++) {
        const star = document.getElementById('star-' + i);
        if (i <= rating) {
            star.classList.add('text-yellow-500');
            star.classList.remove('text-gray-300');
        } else {
            star.classList.remove('text-yellow-500');
            star.classList.add('text-gray-300');
        }
    }
}
setRating(5);
</script>
@endpush
@endsection
