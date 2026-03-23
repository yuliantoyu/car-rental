<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Category;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $query = Car::with('category')->withAvg('reviews', 'rating');

        // Filter by category
        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        // Filter by transmission
        if ($request->transmission) {
            $query->where('transmission', $request->transmission);
        }

        // Filter by price range
        if ($request->min_price) {
            $query->where('price_per_day', '>=', $request->min_price);
        }
        if ($request->max_price) {
            $query->where('price_per_day', '<=', $request->max_price);
        }

        // Filter by status
        if ($request->status) {
            $query->where('status', $request->status);
        } else {
            $query->available();
        }

        // Search
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('brand', 'like', "%{$request->search}%")
                  ->orWhere('model', 'like', "%{$request->search}%");
            });
        }

        // Sort
        $sort = $request->sort ?? 'newest';
        switch ($sort) {
            case 'price_low':
                $query->orderBy('price_per_day', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price_per_day', 'desc');
                break;
            case 'rating':
                $query->orderByDesc('reviews_avg_rating');
                break;
            default:
                $query->latest();
        }

        $cars = $query->paginate(12);
        $categories = Category::all();

        return view('cars.index', compact('cars', 'categories'));
    }

    public function show(Car $car)
    {
        $car->load(['category', 'reviews.user']);
        $car->loadAvg('reviews', 'rating');

        $relatedCars = Car::with('category')
            ->where('category_id', $car->category_id)
            ->where('id', '!=', $car->id)
            ->available()
            ->take(4)
            ->get();

        return view('cars.show', compact('car', 'relatedCars'));
    }
}
