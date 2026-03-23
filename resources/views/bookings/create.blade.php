@extends('layouts.app')

@section('title', 'booking ' . $car->full_name)

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">booking mobil</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- car summary -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="h-48 bg-gray-200">
                @if($car->image)
                <img src="{{ $car->image }}" alt="{{ $car->full_name }}" class="w-full h-full object-cover">
                @endif
            </div>
            <div class="p-4">
                <h3 class="font-bold text-lg">{{ $car->full_name }}</h3>
                <p class="text-gray-500 text-sm mb-2">{{ $car->category->name }}</p>
                <p class="text-blue-600 font-bold text-xl">Rp {{ number_format($car->price_per_day, 0, ',', '.') }}span><span class="text-gray-500 font-normal text-sm">/day</span></p>
            </div>
        </div>

        <!-- booking form -->
        <div class="lg:col-span-2">
            <form action="{{ route('bookings.store', $car) }}" method="POST" class="bg-white rounded-xl shadow-md p-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">tanggal mulai</label>
                        <input type="date" name="start_date" value="{{ old('start_date') }}" min="{{ date('Y-m-d') }}" required class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">tanggal selesai</label>
                        <input type="date" name="end_date" value="{{ old('end_date') }}" min="{{ date('Y-m-d') }}" required class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">catatan (opsional)</label>
                    <textarea name="notes" rows="3" class="w-full border rounded-lg px-4 py-3" placeholder="permintaan khusus...">{{ old('notes') }}</textarea>
                </div>

                <div class="border-t pt-6">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-gray-600">harga per hari:</span>
                        <span>Rp {{ number_format($car->price_per_day, 2, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center text-xl font-bold">
                        <span>total:</span>
                        <span class="text-blue-600">Dihitung pada konfirmasi</span>
                    </div>
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition mt-6">
                    lanjutkan pembayaran
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
