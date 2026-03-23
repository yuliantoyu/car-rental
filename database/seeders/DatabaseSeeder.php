<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Car;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@carrental.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'phone' => '+6281234567890',
        ]);

        // Buat Customer Demo
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '+6281234567891',
        ]);

        // Buat Kategori
        $categories = [
            ['name' => 'Sedan', 'slug' => 'sedan', 'description' => 'Mobil sedan nyaman untuk perjalanan kota'],
            ['name' => 'SUV', 'slug' => 'suv', 'description' => 'Mobil SUV luas untuk keluarga'],
            ['name' => 'MPV', 'slug' => 'mpv', 'description' => 'Mobil keluarga untuk banyak penumpang'],
            ['name' => 'Mewah', 'slug' => 'mewah', 'description' => 'Mobil premium dan mewah'],
            ['name' => 'Sport', 'slug' => 'sport', 'description' => 'Mobil sport untuk performa tinggi'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Buat Mobil dengan gambar nyata
        $cars = [
            [
                'category_id' => 1,
                'brand' => 'Toyota',
                'model' => 'Camry',
                'plate_number' => 'B 1234 KJT',
                'year' => 2023,
                'color' => 'Silver',
                'transmission' => 'automatic',
                'fuel_type' => 'petrol',
                'seats' => 5,
                'price_per_day' => 750000,
                'description' => 'Toyota Camry 2023, nyaman untuk perjalanan bisnis maupun wisata. Dilengkapi fitur canggih dan interior premium.',
                'image' => 'https://images.unsplash.com/photo-1621007947382-bb3c3994e3fb?w=800&q=80',
                'status' => 'available',
            ],
            [
                'category_id' => 2,
                'brand' => 'Honda',
                'model' => 'CR-V',
                'plate_number' => 'B 5678 KJT',
                'year' => 2023,
                'color' => 'Hitam',
                'transmission' => 'automatic',
                'fuel_type' => 'petrol',
                'seats' => 5,
                'price_per_day' => 850000,
                'description' => 'Honda CR-V 2023, SUV kompak yang luas dan irit bahan bakar. Cocok untuk perjalanan keluarga.',
                'image' => 'https://images.unsplash.com/photo-1568844293986-8c3a2e tried6c22?w=800&q=80',
                'status' => 'available',
            ],
            [
                'category_id' => 3,
                'brand' => 'Toyota',
                'model' => 'Innova Zenix',
                'plate_number' => 'B 9012 KJT',
                'year' => 2023,
                'color' => 'Putih',
                'transmission' => 'automatic',
                'fuel_type' => 'hybrid',
                'seats' => 7,
                'price_per_day' => 950000,
                'description' => 'Toyota Innova Zenix Hybrid 2023, MPV premium dengan teknologi hybrid hemat BBM. Sangat cocok untuk liburan keluarga besar.',
                'image' => 'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?w=800&q=80',
                'status' => 'available',
            ],
            [
                'category_id' => 4,
                'brand' => 'BMW',
                'model' => '520i',
                'plate_number' => 'B 3456 KJT',
                'year' => 2023,
                'color' => 'Biru',
                'transmission' => 'automatic',
                'fuel_type' => 'petrol',
                'seats' => 5,
                'price_per_day' => 2500000,
                'description' => 'BMW 520i 2023, sedan mewah dengan performa luar biasa dan interior premium. Untuk Anda yang menginginkan kemewahan.',
                'image' => 'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=800&q=80',
                'status' => 'available',
            ],
            [
                'category_id' => 5,
                'brand' => 'Porsche',
                'model' => '911 Carrera',
                'plate_number' => 'B 7890 KJT',
                'year' => 2023,
                'color' => 'Merah',
                'transmission' => 'automatic',
                'fuel_type' => 'petrol',
                'seats' => 2,
                'price_per_day' => 7500000,
                'description' => 'Porsche 911 Carrera 2023, mobil sport legendaris dengan performa luar biasa. Pengalaman berkendara tak terlupakan.',
                'image' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=800&q=80',
                'status' => 'available',
            ],
            [
                'category_id' => 2,
                'brand' => 'Mitsubishi',
                'model' => 'Pajero Sport',
                'plate_number' => 'B 2345 KJT',
                'year' => 2023,
                'color' => 'Abu-abu',
                'transmission' => 'automatic',
                'fuel_type' => 'diesel',
                'seats' => 7,
                'price_per_day' => 1200000,
                'description' => 'Mitsubishi Pajero Sport 2023, SUV tangguh untuk segala medan. Cocok untuk petualangan off-road maupun jalan raya.',
                'image' => 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=800&q=80',
                'status' => 'available',
            ],
            [
                'category_id' => 1,
                'brand' => 'Honda',
                'model' => 'Civic RS',
                'plate_number' => 'B 6789 KJT',
                'year' => 2023,
                'color' => 'Hitam',
                'transmission' => 'automatic',
                'fuel_type' => 'petrol',
                'seats' => 5,
                'price_per_day' => 650000,
                'description' => 'Honda Civic RS 2023, sedan sporty dengan desain modern dan fitur lengkap. Nyaman untuk harian maupun perjalanan jauh.',
                'image' => 'https://images.unsplash.com/photo-1606611013016-969c19ba27bb?w=800&q=80',
                'status' => 'available',
            ],
            [
                'category_id' => 3,
                'brand' => 'Toyota',
                'model' => 'Alphard',
                'plate_number' => 'B 0123 KJT',
                'year' => 2023,
                'color' => 'Putih',
                'transmission' => 'automatic',
                'fuel_type' => 'petrol',
                'seats' => 7,
                'price_per_day' => 2000000,
                'description' => 'Toyota Alphard 2023, MPV premium dengan kenyamanan kelas VIP. Dilengkapi captain seat dan fitur mewah.',
                'image' => 'https://images.unsplash.com/photo-1605559424843-9e4c228bf1c2?w=800&q=80',
                'status' => 'available',
            ],
        ];

        foreach ($cars as $car) {
            Car::create($car);
        }
    }
}
