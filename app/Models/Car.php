<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'brand',
        'model',
        'plate_number',
        'year',
        'color',
        'transmission',
        'fuel_type',
        'seats',
        'price_per_day',
        'description',
        'image',
        'status',
    ];

    protected $casts = [
        'price_per_day' => 'decimal:2',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function getAverageRatingAttribute()
    {
        return $this->reviews()->avg('rating') ?? 0;
    }

    public function getFullNameAttribute()
    {
        return "{$this->brand} {$this->model} ({$this->year})";
    }

    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->price_per_day, 0, ',', '.');
    }

    public function getTransmissionLabelAttribute()
    {
        return $this->transmission === 'automatic' ? 'Otomatis' : 'Manual';
    }

    public function getFuelTypeLabelAttribute()
    {
        $labels = [
            'petrol' => 'Bensin',
            'diesel' => 'Diesel',
            'electric' => 'Listrik',
            'hybrid' => 'Hybrid',
        ];
        return $labels[$this->fuel_type] ?? $this->fuel_type;
    }

    public function getStatusLabelAttribute()
    {
        $labels = [
            'available' => 'Tersedia',
            'rented' => 'Disewa',
            'maintenance' => 'Perawatan',
        ];
        return $labels[$this->status] ?? $this->status;
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }
}
