<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;


class ProductController extends Controller
{
    public function create()
    {
        return view('products.create', [
            'categories' => Category::all()
        ]);
    }

    public function store(Request $request)
    {
        // validasi sederhana
        $request->validate([
            'name' => 'required',
            'image' => 'required|image',
            'price' => 'required|numeric',
        ]);

        // simpan file gambar
        $imagePath = $request->file('image')->store('products', 'public');
        
        // simpan produk
        Product::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'image' => 'storage/'.$imagePath,
            'price' => $request->price,
            'category_id' => $request->category_id,
        ]);

        

        return redirect()->route('shop.index')->with('success', 'Product added successfully!');
    }

     public function show($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();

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