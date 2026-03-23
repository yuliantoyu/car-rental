@extends('layouts.app')

@section('title', $car->full_name)

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <!-- breadcrumb -->
    <nav class="mb-6 text-sm">
        <a href="{{ route('home') }}" class="text-gray-500 hover:text-blue-600">home</a>
        <span class="mx-2 text-gray-400">/</span>
        <a href="{{ route('cars.index') }}" class="text-gray-500 hover:text-blue-600">mobil</a>
        <span class="mx-2 text-gray-400">/</span>
        <span class="text-gray-800">{{ $car->full_name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Car Details -->
        <div class="lg:col-span-2">
            <!-- image -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden mb-6">
                <div class="h-80 bg-gray-200">
                    @if($car->image)
                    <img src="{{ $car->image }}" alt="{{ $car->full_name }}" class="w-full h-full object-cover">
                    @else
                    <div class="w-full h-full flex items-center justify-center">
                        <i class="fas fa-car text-8xl text-gray-400"></i>
                    </div>
                    @endif
                </div>
            </div>

            <!-- info Cards -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white rounded-xl shadow-md p-4 text-center">
                    <i class="fas fa-users text-2xl text-blue-600 mb-2"></i>
                    <p class="text-gray-600 text-sm">kursi</p>
                    <p class="font-bold text-lg">{{ $car->seats }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-md p-4 text-center">
                    <i class="fas fa-cog text-2xl text-blue-600 mb-2"></i>
                    <p class="text-gray-600 text-sm">transmisi</p>
                    <p class="font-bold text-lg">{{ $car->transmission_label }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-md p-4 text-center">
                    <i class="fas fa-gas-pump text-2xl text-blue-600 mb-2"></i>
                    <p class="text-gray-600 text-sm">bahan bakar</p>
                    <p class="font-bold text-lg">{{ $car->fuel_type_label }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-md p-4 text-center">
                    <i class="fas fa-calendar text-2xl text-blue-600 mb-2"></i>
                    <p class="text-gray-600 text-sm">tahun</p>
                    <p class="font-bold text-lg">{{ $car->year }}</p>
                </div>
            </div>

            <!-- description -->
            <div class="bg-white rounded-xl shadow-md p-6 mb-6">
                <h2 class="font-bold text-xl mb-4">deskripsi</h2>
                <p class="text-gray-600">{{ $car->description ?? 'tidak ada deskripsi.' }}</p>
            </div>

            <!-- specifications -->
            <div class="bg-white rounded-xl shadow-md p-6 mb-6">
                <h2 class="font-bold text-xl mb-4">spesifikasi</h2>
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-600">merk</span>
                        <span class="font-medium">{{ $car->brand }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-600">model</span>
                        <span class="font-medium">{{ $car->model }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-600">tahun</span>
                        <span class="font-medium">{{ $car->year }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-600">warna</span>
                        <span class="font-medium">{{ $car->color }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-600">nomor polisi</span>
                        <span class="font-medium">{{ $car->plate_number }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-600">kategori</span>
                        <span class="font-medium">{{ $car->category->name }}</span>
                    </div>
                </div>
            </div>

            <!-- reviews -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-xl">ulasan</h2>
                    <div class="flex items-center">
                        <i class="fas fa-star text-yellow-500 mr-1"></i>
                        <span class="font-bold">{{ number_format($car->reviews_avg_rating ?? 0, 1) }}</span>
                        <span class="text-gray-500 ml-1">({{ $car->reviews->count() }} ulasan)</span>
                    </div>
                </div>

                @if($car->reviews->count() > 0)
                <div class="space-y-4">
                    @foreach($car->reviews as $review)
                    <div class="border-b pb-4">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold mr-3">
                                    {{ strtoupper($review->user->name[0]) }}
                                </div>
                                <div>
                                    <p class="font-medium">{{ $review->user->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $review->created_at->diffForhumans() }}</p>
                                </div>
                            </div>
                            <div class="flex text-yellow-500">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= $review->rating ? '' : 'text-gray-300' }}"></i>
                                @endfor
                            </div>
                        </div>
                        <p class="text-gray-600">{{ $review->comment }}</p>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-gray-500 text-center py-4">belum ada ulasan.</p>
                @endif
            </div>
        </div>

        <!-- booking sidebar -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-md p-6 sticky top-24">
                <h2 class="font-bold text-xl mb-2">{{ $car->full_name }}</h2>
                <div class="flex items-center mb-4">
                    <span class="text-3xl font-bold text-blue-600">Rp {{ number_format($car->price_per_day, 0, ',', '.') }}</span>
                    <span class="text-gray-500 ml-2">/day</span>
                </div>

                @if($car->status === 'available')
                <a href="{{ route('bookings.create', $car) }}" class="block w-full bg-blue-600 text-white text-center py-3 rounded-lg font-semibold hover:bg-blue-700 transition mb-4">
                        booking sekar
                    </a>
                @else
                <div class="bg-red-100 text-red-700 text-center py-3 rounded-lg mb-4">
                        mobil ini sedang tidak tersedia ({{ $car->status_label }})
                    </div>
                @endif

                <div class="border-t pt-4 space-y-3 text-sm">
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        pembatalkan gratis
                    </div>
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        termasuk asuransi lengkapan
                    </div>
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        bantuan 24 jam
                    </div>
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        tanpa bi fee tersemben
                    </div>
            </div>
        </div>
    </div>

    <!-- related cars -->
    @if($relatedCars->count() > 0)
    <div class="mt-12">
        <h2 class="text-2xl font-bold mb-6">mobil terkait</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($relatedCars as $relatedCar)
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition">
                <div class="h-40 bg-gray-200 relative">
                    @if($relatedCar->image)
                    <img src="{{ $relatedCar->image }}" alt="{{ $relatedCar->full_name }}" class="w-full h-full object-cover">
                    @else
                    <div class="w-full h-full flex items-center justify-center">
                        <i class="fas fa-car text-4xl text-gray-400"></i>
                    </div>
                    @endif
                </div>
                <div class="p-4">
                    <h3 class="font-bold text-gray-800 mb-1">{{ $relatedCar->full_name }}</h3>
                    <p class="text-blue-600 font-bold">Rp {{ number_format($relatedCar->price_per_day, 0, ',', '.') }} <span class="text-gray-500 font-normal text-sm">/day</span></p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
@endsection
