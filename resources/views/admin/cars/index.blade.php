@extends('layouts.admin')

@section('page-title', 'Cars')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Cars</h1>
    <a href="{{ route('admin.cars.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
        <i class="fas fa-plus mr-2"></i>Add Car
    </a>
</div>

<!-- Filters -->
<div class="bg-white rounded-xl shadow-md p-4 mb-6">
    <form method="GET" class="flex flex-wrap gap-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." class="border rounded-lg px-4 py-2 w-64">
        <select name="category" class="border rounded-lg px-4 py-2">
            <option value="">All Categories</option>
            @foreach(\App\Models\Category::all() as $cat)
            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        <select name="status" class="border rounded-lg px-4 py-2">
            <option value="">All Status</option>
            <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Available</option>
            <option value="rented" {{ request('status') == 'rented' ? 'selected' : '' }}>Rented</option>
            <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
        </select>
        <button type="submit" class="bg-gray-100 px-4 py-2 rounded-lg hover:bg-gray-200">Filter</button>
    </form>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr class="text-left text-gray-600">
                <th class="px-6 py-4">Car</th>
                <th class="px-6 py-4">Category</th>
                <th class="px-6 py-4">Price/Day</th>
                <th class="px-6 py-4">Status</th>
                <th class="px-6 py-4">Bookings</th>
                <th class="px-6 py-4">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cars as $car)
            <tr class="border-b hover:bg-gray-50">
                <td class="px-6 py-4">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-gray-200 rounded mr-3 overflow-hidden">
                            @if($car->image)
                            <img src="{{ asset('storage/' . $car->image) }}" class="w-full h-full object-cover">
                            @else
                            <div class="w-full h-full flex items-center justify-center">
                                <i class="fas fa-car text-gray-400"></i>
                            </div>
                            @endif
                        </div>
                        <div>
                            <p class="font-medium">{{ $car->full_name }}</p>
                            <p class="text-sm text-gray-500">{{ $car->plate_number }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4">{{ $car->category->name }}</td>
                <td class="px-6 py-4">${{ number_format($car->price_per_day, 0) }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 rounded text-xs
                        {{ $car->status === 'available' ? 'bg-green-100 text-green-700' : '' }}
                        {{ $car->status === 'rented' ? 'bg-red-100 text-red-700' : '' }}
                        {{ $car->status === 'maintenance' ? 'bg-yellow-100 text-yellow-700' : '' }}">
                        {{ ucfirst($car->status) }}
                    </span>
                </td>
                <td class="px-6 py-4">{{ $car->bookings_count }}</td>
                <td class="px-6 py-4">
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.cars.show', $car) }}" class="text-blue-600 hover:text-blue-700"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('admin.cars.edit', $car) }}" class="text-yellow-600 hover:text-yellow-700"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.cars.destroy', $car) }}" method="POST" onsubmit="return confirm('Delete this car?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-700"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="p-4 border-t">
        {{ $cars->withQueryString()->links() }}
    </div>
</div>
@endsection
