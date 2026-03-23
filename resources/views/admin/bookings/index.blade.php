@extends('layouts.admin')

@section('page-title', 'Bookings')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Bookings</h1>
</div>

<!-- Filters -->
<div class="bg-white rounded-xl shadow-md p-4 mb-6">
    <form method="GET" class="flex flex-wrap gap-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by code or customer..." class="border rounded-lg px-4 py-2 w-64">
        <select name="status" class="border rounded-lg px-4 py-2">
            <option value="">All Status</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>
        <input type="date" name="date_from" value="{{ request('date_from') }}" class="border rounded-lg px-4 py-2">
        <input type="date" name="date_to" value="{{ request('date_to') }}" class="border rounded-lg px-4 py-2">
        <button type="submit" class="bg-gray-100 px-4 py-2 rounded-lg hover:bg-gray-200">Filter</button>
    </form>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr class="text-left text-gray-600">
                <th class="px-6 py-4">Code</th>
                <th class="px-6 py-4">Customer</th>
                <th class="px-6 py-4">Car</th>
                <th class="px-6 py-4">Date</th>
                <th class="px-6 py-4">Total</th>
                <th class="px-6 py-4">Status</th>
                <th class="px-6 py-4">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $booking)
            <tr class="border-b hover:bg-gray-50">
                <td class="px-6 py-4 font-medium">{{ $booking->booking_code }}</td>
                <td class="px-6 py-4">{{ $booking->user->name }}</td>
                <td class="px-6 py-4">{{ $booking->car->full_name }}</td>
                <td class="px-6 py-4 text-sm">{{ $booking->start_date->format('M d') }} - {{ $booking->end_date->format('M d, Y') }}</td>
                <td class="px-6 py-4 font-bold">${{ number_format($booking->total_price, 0) }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 rounded text-xs
                        {{ $booking->status === 'confirmed' ? 'bg-green-100 text-green-700' : '' }}
                        {{ $booking->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                        {{ $booking->status === 'completed' ? 'bg-blue-100 text-blue-700' : '' }}
                        {{ $booking->status === 'cancelled' ? 'bg-red-100 text-red-700' : '' }}">
                        {{ ucfirst($booking->status) }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.bookings.show', $booking) }}" class="text-blue-600 hover:text-blue-700"><i class="fas fa-eye"></i></a>
                        @if($booking->status === 'pending')
                        <form action="{{ route('admin.bookings.confirm', $booking) }}" method="POST">
                            @csrf
                            <button type="submit" class="text-green-600 hover:text-green-700"><i class="fas fa-check"></i></button>
                        </form>
                        @endif
                        @if($booking->status === 'confirmed')
                        <form action="{{ route('admin.bookings.complete', $booking) }}" method="POST">
                            @csrf
                            <button type="submit" class="text-blue-600 hover:text-blue-700"><i class="fas fa-check-double"></i></button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="p-4 border-t">
        {{ $bookings->withQueryString()->links() }}
    </div>
</div>
@endsection
