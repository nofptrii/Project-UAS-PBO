<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        // Ambil semua kategori untuk dropdown filter
        // Kalau tabel categories kamu TIDAK punya kolom "name", ganti jadi Category::all()
        $categories = Category::all();

        $query = Product::query();

        // Filter kategori via query string: /shop?category=slug
        if ($request->filled('category')) {
            $category = Category::where('slug', $request->category)->first();

            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        // Search via query string: /shop?search=kata
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->latest()->paginate(12)->withQueryString();

        $searchQuery = $request->search;

        return view('shop', compact('products', 'categories', 'searchQuery'));
    }

    // Halaman detail produk pakai slug: /shop/{slug}
   public function show($slug)
{
    $product = Product::where('slug', $slug)->firstOrFail();

    // Ambil related products
    $relatedProducts = Product::where('category_id', $product->category_id)
                              ->where('id', '!=', $product->id)
                              ->inRandomOrder()
                              ->limit(4)
                              ->get();

    return view('shop-details', [
        'product' => $product,
        'relatedProducts' => $relatedProducts,
    ]);
}
}