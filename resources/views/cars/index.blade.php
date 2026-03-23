@extends('layouts.app')

@section('title', 'Daftar Mobil')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <!-- Filters -->
    <div class="flex flex-col lg:flex-row gap-8">
        <aside class="w-full lg:w-64 flex-shrink-0">
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="font-bold text-lg mb-4">Filter</h3>
                <form method="GET" action="{{ route('cars.index') }}">
                    <!-- search -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">cari</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Merek atau model..." class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <!-- category -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kateori</label>
                        <select name="category" class="w-full border rounded-lg px-3 py-2">
                            <option value="">Semua Kateori</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- transmission -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">transmisi</label>
                        <select name="transmission" class="w-full border rounded-lg px-3 py-2">
                            <option value="">Semua Tipe</option>
                            <option value="manual" {{ request('transmission') == 'manual' ? 'selected' : '' }}>Manual</option>
                            <option value="automatic" {{ request('transmission') == 'automatic' ? 'selected' : '' }}>Otomatis</option>
                        </select>
                    </div>

                    <!-- Price range -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Rentang Harga</label>
                        <div class="flex space-x-2">
                            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="w-1/2 border rounded-lg px-3 py-2">
                            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="w-1/2 border rounded-lg px-3 py-2">
                        </div>
                    </div>

                    <!-- Sort -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">urutkan</label>
                        <select name="sort" class="w-full border rounded-lg px-3 py-2">
                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Terbaru</option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga Terendah</option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga Terterting</option>
                            <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Rating Terting</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
                        Terapkan filter
                    </button>
                    <a href="{{ route('cars.index') }}" class="block text-center text-gray-600 mt-2 hover:text-blue-600">Hapus filter</a>
                </form>
            </div>
        </aside>

        <!-- cars grid -->
        <div class="flex-1">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">daftar mobil</h1>
                <span class="text-gray-600">{{ $cars->total() }} mobil tersedia</span>
            </div>

            @if($cars->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                @foreach($cars as $car)
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition">
                    <div class="h-48 bg-gray-200 relative">
                        @if($car->image)
                        <img src="{{ $car->image }}" alt="{{ $car->full_name }}" class="w-full h-full object-cover">
                        @else
                        <div class="w-full h-full flex items-center justify-center">
                            <i class="fas fa-car text-6xl text-gray-400"></i>
                        </div>
                        @endif
                        <span class="absolute top-3 right-3 {{ $car->status == 'available' ? 'bg-green-500' : 'bg-red-500' }} text-white text-xs px-2 py-1 rounded">
 $car->status_label }}</span>
                    </div>
                    <div class="p-5">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm text-blue-600 font-medium">{{ $car->category->name }}</span>
                            <div class="flex items-center text-yellow-500">
                                <i class="fas fa-star text-sm"></i>
                                <span class="text-sm text-gray-600 ml-1">{{ number_format($car->reviews_avg_rating ?? 0, 1) }}</span>
                            </div>
                        </div>
                        <h3 class="font-bold text-lg text-gray-800 mb-2">{{ $car->full_name }}</h3>
                        <p class="text-gray-500 text-sm mb-3">{{ $car->color }} | {{ $car->plate_number }}</p>
                        <div class="flex items-center text-gray-500 text-sm mb-4 space-x-3">
                            <span><i class="fas fa-users mr-1"></i> {{ $car->seats }}</ kursi</span>
                            <span><i class="fas fa-cog mr-1"></i> {{ $car->transmission_label }}</span>
                            <span><i class="fas fa-gas-pump mr-1"></i> {{ $car->fuel_type_label }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-xl font-bold text-blue-600">Rp {{ number_format($car->price_per_day, 0, ',', '.') }}</span>
                                <span class="text-gray-500 text-sm">/day</span>
                            </div>
                            <a href="{{ route('cars.show', $car) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                                Detail
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- pagination -->
            <div class="mt-8">
                {{ $cars->withQueryString()->links() }}
            </div>
            @else
            <div class="bg-white rounded-xl shadow-md p-12 text-center">
                <i class="fas fa-car text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-800 mb-2">mobil tidak tersedia</h3>
                <p class="text-gray-600">Coba ubah filter untuk menemukan mobil tersedia.</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
