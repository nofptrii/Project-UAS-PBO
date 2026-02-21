<?php

namespace App\Http\Controllers;

use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->where('is_featured', true)
            ->latest()
            ->limit(8)
            ->get();

        if ($products->isEmpty()) {
            $products = Product::with('category')->latest()->limit(8)->get();
        }

        return view('home', compact('products'));
    }
}