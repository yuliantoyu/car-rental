@extends('layouts.admin')

@section('page-title', 'User Details')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center mb-6">
        <a href="{{ route('admin.users.index') }}" class="mr-4 text-gray-600 hover:text-gray-800">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="text-2xl font-bold">{{ $user->name }}</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-md p-6 text-center">
            <div class="w-24 h-24 bg-blue-500 rounded-full flex items-center justify-center text-white text-4xl font-bold mx-auto mb-4">
                {{ strtoupper($user->name[0]) }}
            </div>
            <h2 class="text-xl font-bold">{{ $user->name }}</h2>
            <p class="text-gray-500">{{ $user->email }}</p>
            <span class="inline-block mt-2 px-3 py-1 {{ $user->role == 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-gray-100 text-gray-700' }} rounded-full text-sm">
                {{ ucfirst($user->role) }}
            </span>
        </div>

        <div class="lg:col-span-2 bg-white rounded-xl shadow-md p-6">
            <h3 class="font-bold text-lg mb-4">User Information</h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-500 text-sm">Phone</p>
                    <p class="font-medium">{{ $user->phone ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Address</p>
                    <p class="font-medium">{{ $user->address ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">ID Card</p>
                    <p class="font-medium">{{ $user->id_card_number ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Driver License</p>
                    <p class="font-medium">{{ $user->driver_license ?? '-' }}</p>
                </div>
            </div>

            <div class="mt-6 flex space-x-4">
                <a href="{{ route('admin.users.edit', $user) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Edit</a>
                @if($user->id != auth()->id())
                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Delete this user?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="bg-red-100 text-red-600 px-4 py-2 rounded-lg hover:bg-red-200">Delete</button>
                </form>
                @endif
            </div>
        </div>
    </div>

    <!-- User Bookings -->
    <div class="bg-white rounded-xl shadow-md p-6 mt-6">
        <h3 class="font-bold text-lg mb-4">Booking History</h3>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="text-left text-gray-500 border-b">
                        <th class="pb-3">Code</th>
                        <th class="pb-3">Car</th>
                        <th class="pb-3">Date</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($user->bookings as $booking)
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
                        <td class="py-3">${{ number_format($booking->total_price, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
