@extends('layouts.app')

@section('title', 'Home')

@push('styles')
<style>
.hero-slider {
    position: relative;
    width: 100%;
    height: 600px;
    overflow: hidden;
}
.slider-container {
    position: relative;
    width: 100%;
    height: 100%;
}
.slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    transition: opacity 1s ease-in-out;
}
.slide.active {
    opacity: 1;
}
.slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.slide-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(to right, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.3) 50%, rgba(0,0,0,0.1) 100%);
}
.slide-content {
    position: absolute;
    top: 50%;
    left: 10%;
    transform: translateY(-50%);
    color: white;
    max-width: 600px;
    z-index: 10;
}
.slide-content h1 {
    font-size: 3.5rem;
    font-weight: 800;
    margin-bottom: 1rem;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}
.slide-content p {
    font-size: 1.25rem;
    margin-bottom: 2rem;
    opacity: 0.9;
}
.slider-nav {
    position: absolute;
    bottom: 30px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 12px;
    z-index: 20;
}
.slider-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: rgba(255,255,255,0.5);
    cursor: pointer;
    transition: all 0.3s;
}
.slider-dot.active {
    background: white;
    transform: scale(1.2);
}
.slider-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 50px;
    height: 50px;
    background: rgba(255,255,255,0.2);
    color: white;
    border: none;
    border-radius: 50%;
    cursor: pointer;
    font-size: 1.5rem;
    transition: all 0.3s;
    z-index: 20;
    display: flex;
    align-items: center;
    justify-content: center;
}
.slider-arrow:hover {
    background: rgba(255,255,255,0.4);
}
.slider-arrow.prev { left: 20px; }
.slider-arrow.next { right: 20px; }
@media (max-width: 768px) {
    .hero-slider { height: 500px; }
    .slide-content h1 { font-size: 2rem; }
    .slide-content p { font-size: 1rem; }
    .slide-content { left: 5%; right: 5%; }
}
</style>
@endpush

@section('content')
<!-- Hero Slider -->
<div class="hero-slider">
    <div class="slider-container">
        <!-- Slide 1 -->
        <div class="slide active">
            <img src="https://images.unsplash.com/photo-1485291571150-772bcfc10da5?w=1920&q=80" alt="Luxury Car Rental">
            <div class="slide-overlay"></div>
            <div class="slide-content">
                <h1>Rental Mobil Premium</h1>
                <p>Nikmati pengalaman berkendara dengan mobil premium pilihan terbaik. Layanan 24 jam dan harga terjangkau.</p>
                <a href="{{ route('cars.index') }}" class="bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition inline-block">
                    Lihat Armada <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
        
        <!-- Slide 2 -->
        <div class="slide">
            <img src="https://images.unsplash.com/photo-1449965408869-ebd3fee56a57?w=1920&q=80" alt="Family Car Rental">
            <div class="slide-overlay"></div>
            <div class="slide-content">
                <h1>Liburan Keluarga Seru</h1>
                <p>MPV dan SUV luas untuk perjalanan keluarga yang nyaman. Kapasitas 7 penumpang dengan bagasi luas.</p>
                <a href="{{ route('cars.index', ['category' => 3]) }}" class="bg-green-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-700 transition inline-block">
                    Pilih MPV <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
        
        <!-- Slide 3 -->
        <div class="slide">
            <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=1920&q=80" alt="Sports Car Rental">
            <div class="slide-overlay"></div>
            <div class="slide-content">
                <h1>Pengalaman Sport Car</h1>
                <p>Rasakan sensasi berkendara mobil sport legendaris. Untuk momen spesial yang tak terlupakan.</p>
                <a href="{{ route('cars.index', ['category' => 5]) }}" class="bg-red-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-red-700 transition inline-block">
                    Lihat Sport Car <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
        
        <!-- Slide 4 -->
        <div class="slide">
            <img src="https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?w=1920&q=80" alt="SUV Adventure">
            <div class="slide-overlay"></div>
            <div class="slide-content">
                <h1>Petualangan Tanpa Batas</h1>
                <p>SUV tangguh untuk segala medan. Siap menemani petualangan Anda ke mana saja.</p>
                <a href="{{ route('cars.index', ['category' => 2]) }}" class="bg-yellow-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-yellow-700 transition inline-block">
                    Pilih SUV <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Navigation Arrows -->
    <button class="slider-arrow prev"><i class="fas fa-chevron-left"></i></button>
    <button class="slider-arrow next"><i class="fas fa-chevron-right"></i></button>
    
    <!-- Dots Navigation -->
    <div class="slider-nav">
        <div class="slider-dot active" data-slide="0"></div>
        <div class="slider-dot" data-slide="1"></div>
        <div class="slider-dot" data-slide="2"></div>
        <div class="slider-dot" data-slide="3"></div>
    </div>
</div>

<!-- Quick Stats -->
<section class="bg-blue-600 text-white py-8">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-4xl font-bold">50+</div>
                <div class="text-blue-200">Armada Mobil</div>
            </div>
            <div>
                <div class="text-4xl font-bold">1000+</div>
                <div class="text-blue-200">Pelanggan Puas</div>
            </div>
            <div>
                <div class="text-4xl font-bold">24/7</div>
                <div class="text-blue-200">Layanan Support</div>
            </div>
            <div>
                <div class="text-4xl font-bold">5+</div>
                <div class="text-blue-200">Tahun Pengalaman</div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">Jelajahi Berdasarkan Kategori</h2>
        <div class="grid grid-cols-2 md:grid-cols-5 gap-6">
            @foreach($categories as $category)
            <a href="{{ route('cars.index', ['category' => $category->id]) }}" class="bg-gray-50 rounded-xl p-6 text-center hover:shadow-lg transition group">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-blue-600 transition">
                    <i class="fas fa-car text-2xl text-blue-600 group-hover:text-white transition"></i>
                </div>
                <h3 class="font-semibold text-gray-800">{{ $category->name }}</h3>
                <p class="text-sm text-gray-500">{{ $category->cars_count }} mobil</p>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Cars Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800">Mobil Pilihan</h2>
            <a href="{{ route('cars.index') }}" class="text-blue-600 hover:text-blue-700 font-semibold">
                Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($featuredCars as $car)
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition">
                <div class="h-48 bg-gray-200 relative">
                    @if($car->image)
                    <img src="{{ $car->image }}" alt="{{ $car->full_name }}" class="w-full h-full object-cover">
                    @else
                    <div class="w-full h-full flex items-center justify-center">
                        <i class="fas fa-car text-6xl text-gray-400"></i>
                    </div>
                    @endif
                    <span class="absolute top-3 right-3 {{ $car->status == 'available' ? 'bg-green-500' : 'bg-red-500' }} text-white text-xs px-2 py-1 rounded">{{ $car->status_label }}</span>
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
                    <div class="flex items-center text-gray-500 text-sm mb-4 space-x-4">
                        <span><i class="fas fa-users mr-1"></i> {{ $car->seats }} kursi</span>
                        <span><i class="fas fa-cog mr-1"></i> {{ $car->transmission_label }}</span>
                        <span><i class="fas fa-gas-pump mr-1"></i> {{ $car->fuel_type_label }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-2xl font-bold text-blue-600">Rp {{ number_format($car->price_per_day, 0, ',', '.') }}</span>
                            <span class="text-gray-500 text-sm">/hari</span>
                        </div>
                        <a href="{{ route('cars.show', $car) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                            Detail
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">Mengapa Memilih Kami</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-dollar-sign text-3xl text-blue-600"></i>
                </div>
                <h3 class="font-bold text-xl mb-2">Harga Terbaik</h3>
                <p class="text-gray-600">Harga kompetitif tanpa biaya tersembunyi. Dapatkan nilai terbaik untuk uang Anda.</p>
            </div>
            <div class="text-center">
                <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shield-alt text-3xl text-green-600"></i>
                </div>
                <h3 class="font-bold text-xl mb-2">Asuransi Lengkap</h3>
                <p class="text-gray-600">Semua kendaraan dilengkapi dengan asuransi lengkap untuk keamanan Anda.</p>
            </div>
            <div class="text-center">
                <div class="w-20 h-20 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-headset text-3xl text-yellow-600"></i>
                </div>
                <h3 class="font-bold text-xl mb-2">Bantuan 24/7</h3>
                <p class="text-gray-600">Tim support kami tersedia 24 jam untuk membantu Anda kapan saja.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-gradient-to-r from-blue-600 to-blue-800 text-white">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold mb-4">Siap Memulai Petualangan?</h2>
        <p class="text-xl mb-8 opacity-90">Sewa mobil sekarang dan nikmati perjalanan tanpa khawatir!</p>
        <a href="{{ route('cars.index') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition inline-block">
            Booking Sekarang <i class="fas fa-arrow-right ml-2"></i>
        </a>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.slider-dot');
    const prevBtn = document.querySelector('.slider-arrow.prev');
    const nextBtn = document.querySelector('.slider-arrow.next');
    let currentSlide = 0;
    let autoSlideInterval;

    function showSlide(index) {
        slides.forEach(slide => slide.classList.remove('active'));
        dots.forEach(dot => dot.classList.remove('active'));
        
        currentSlide = (index + slides.length) % slides.length;
        slides[currentSlide].classList.add('active');
        dots[currentSlide].classList.add('active');
    }

    function nextSlide() {
        showSlide(currentSlide + 1);
    }

    function prevSlide() {
        showSlide(currentSlide - 1);
    }

    function startAutoSlide() {
        autoSlideInterval = setInterval(nextSlide, 5000);
    }

    function stopAutoSlide() {
        clearInterval(autoSlideInterval);
    }

    // Event listeners
    nextBtn.addEventListener('click', () => {
        stopAutoSlide();
        nextSlide();
        startAutoSlide();
    });

    prevBtn.addEventListener('click', () => {
        stopAutoSlide();
        prevSlide();
        startAutoSlide();
    });

    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            stopAutoSlide();
            showSlide(index);
            startAutoSlide();
        });
    });

    // Start auto slide
    startAutoSlide();
});
</script>
@endpush
