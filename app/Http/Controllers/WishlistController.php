<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlistIds = session('wishlist') ?? [];

        $wishlist = Product::whereIn('id', $wishlistIds)->get();

        return view('wishlist', compact('wishlist'));
    }

    public function add($productId)
    {
        $wishlist = session('wishlist') ?? [];

        if (!in_array($productId, $wishlist)) {
            $wishlist[] = $productId;
        }

        session(['wishlist' => $wishlist]);

        return back()->with('success', 'Produk ditambahkan ke wishlist.');
    }

    public function remove($productId)
    {
        $wishlist = session('wishlist') ?? [];

        if (($key = array_search($productId, $wishlist)) !== false) {
            unset($wishlist[$key]);
        }

        session(['wishlist' => $wishlist]);

        return back()->with('success', 'Produk dihapus dari wishlist.');
    }
}
