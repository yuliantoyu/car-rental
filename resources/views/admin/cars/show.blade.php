@extends('layouts.admin')

@section('page-title', 'Car Details')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center mb-6">
        <a href="{{ route('admin.cars.index') }}" class="mr-4 text-gray-600 hover:text-gray-800">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="text-2xl font-bold">{{ $car->full_name }}</h1>
        <span class="ml-4 px-3 py-1 rounded text-sm
            {{ $car->status === 'available' ? 'bg-green-100 text-green-700' : '' }}
            {{ $car->status === 'rented' ? 'bg-red-100 text-red-700' : '' }}
            {{ $car->status === 'maintenance' ? 'bg-yellow-100 text-yellow-700' : '' }}">
            {{ ucfirst($car->status) }}
        </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="h-64 bg-gray-200">
                @if($car->image)
                <img src="{{ asset('storage/' . $car->image) }}" class="w-full h-full object-cover">
                @else
                <div class="w-full h-full flex items-center justify-center">
                    <i class="fas fa-car text-8xl text-gray-400"></i>
                </div>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6">
            <h3 class="font-bold text-lg mb-4">Car Details</h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-500 text-sm">Brand</p>
                    <p class="font-medium">{{ $car->brand }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Model</p>
                    <p class="font-medium">{{ $car->model }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Year</p>
                    <p class="font-medium">{{ $car->year }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Plate Number</p>
                    <p class="font-medium">{{ $car->plate_number }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Color</p>
                    <p class="font-medium">{{ $car->color }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Category</p>
                    <p class="font-medium">{{ $car->category->name }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Transmission</p>
                    <p class="font-medium">{{ ucfirst($car->transmission) }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Fuel Type</p>
                    <p class="font-medium">{{ ucfirst($car->fuel_type) }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Seats</p>
                    <p class="font-medium">{{ $car->seats }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Price/Day</p>
                    <p class="font-medium text-blue-600">${{ number_format($car->price_per_day, 2) }}</p>
                </div>
            </div>

            <div class="mt-6 pt-6 border-t">
                <p class="text-gray-500 text-sm mb-2">Description</p>
                <p class="text-gray-700">{{ $car->description ?? 'No description' }}</p>
            </div>

            <div class="mt-6 flex space-x-4">
                <a href="{{ route('admin.cars.edit', $car) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    Edit
                </a>
                <form action="{{ route('admin.cars.destroy', $car) }}" method="POST" onsubmit="return confirm('Delete this car?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="bg-red-100 text-red-600 px-4 py-2 rounded-lg hover:bg-red-200">Delete</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Bookings -->
    <div class="bg-white rounded-xl shadow-md p-6 mt-6">
        <h3 class="font-bold text-lg mb-4">Booking History</h3>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="text-left text-gray-500 border-b">
                        <th class="pb-3">Code</th>
                        <th class="pb-3">Customer</th>
                        <th class="pb-3">Date</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($car->bookings as $booking)
                    <tr class="border-b">
                        <td class="py-3">{{ $booking->booking_code }}</td>
                        <td class="py-3">{{ $booking->user->name }}</td>
                        <td class="py-3">{{ $booking->start_date->format('M d') }} - {{ $booking->end_date->format('M d, Y') }}</td>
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
