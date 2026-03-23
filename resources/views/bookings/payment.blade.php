@extends('layouts.app')

@section('title', 'Payment')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Complete Payment</h1>

    <div class="bg-white rounded-xl shadow-md p-6 mb-6">
        <h2 class="font-bold text-lg mb-4">Booking Summary</h2>
        <div class="flex items-center space-x-4 mb-4">
            <div class="w-20 h-16 bg-gray-200 rounded-lg overflow-hidden">
                @if($booking->car->image)
                <img src="{{ asset('storage/' . $booking->car->image) }}" class="w-full h-full object-cover">
                @endif
            </div>
            <div>
                <p class="font-bold">{{ $booking->car->full_name }}</p>
                <p class="text-sm text-gray-500">{{ $booking->start_date->format('M d') }} - {{ $booking->end_date->format('M d, Y') }}</p>
            </div>
        </div>
        <div class="border-t pt-4">
            <div class="flex justify-between text-lg font-bold">
                <span>Total</span>
                <span class="text-blue-600">${{ number_format($booking->total_price, 2) }}</span>
            </div>
        </div>
    </div>

    <form action="{{ route('bookings.process-payment', $booking) }}" method="POST">
        @csrf

        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="font-bold text-lg mb-4">Payment Method</h2>
            <div class="space-y-3">
                <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50">
                    <input type="radio" name="payment_method" value="credit_card" class="mr-3" checked>
                    <i class="fas fa-credit-card text-xl mr-3 text-blue-600"></i>
                    <span>Credit / Debit Card</span>
                </label>
                <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50">
                    <input type="radio" name="payment_method" value="bank_transfer" class="mr-3">
                    <i class="fas fa-university text-xl mr-3 text-green-600"></i>
                    <span>Bank Transfer</span>
                </label>
                <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50">
                    <input type="radio" name="payment_method" value="e_wallet" class="mr-3">
                    <i class="fas fa-wallet text-xl mr-3 text-purple-600"></i>
                    <span>E-Wallet</span>
                </label>
                <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50">
                    <input type="radio" name="payment_method" value="cash" class="mr-3">
                    <i class="fas fa-money-bill text-xl mr-3 text-yellow-600"></i>
                    <span>Cash on Pickup</span>
                </label>
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition mt-6">
                Pay ${{ number_format($booking->total_price, 2) }}
            </button>
        </div>
    </form>
</div>
@endsection
