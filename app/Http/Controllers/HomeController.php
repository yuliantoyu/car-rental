<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('cars')->get();
        $featuredCars = Car::with('category')
            ->withAvg('reviews', 'rating')
            ->available()
            ->latest()
            ->take(6)
            ->get();

        return view('home', compact('categories', 'featuredCars'));
    }
}
