@extends('layouts.main')

@section('title', 'Wishlist')

@section('content')
<!-- Breadcrumb Begin -->
<div class="breadcrumb-option">
    <div class="container">
        <div class="breadcrumb__text">
            <h2>Wishlist</h2>
            <div class="breadcrumb__links">
                <a href="{{ route('home') }}">Home</a>
                <span>Wishlist</span>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->

<!-- Wishlist Section Begin -->
<section class="wishlist spad">
    <div class="container">

        @if (count($wishlist) > 0)
            <div class="wishlist__cart__table overflow-auto">
                <table class="table-auto w-full border-collapse border border-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 border">Produk</th>
                            <th class="px-4 py-2 border">Harga</th>
                            <th class="px-4 py-2 border">Stok</th>
                            <th class="px-4 py-2 border"></th>
                            <th class="px-4 py-2 border"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($wishlist as $product)
                            <tr class="text-center">
                               <td class="px-4 py-3 border flex items-center space-x-3">
                                    <img src="{{ asset($product->image) }}"
                                        alt="{{ $product->name }}"
                                        class="w-12 h-12 object-cover rounded border border-gray-200">
                                    <span class="font-medium text-gray-800 text-sm md:text-base">{{ $product->name }}</span>
                                </td>

                                <td class="px-4 py-3 border text-red-600 font-semibold">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 border">
                                    {{ $product->stock > 0 ? 'In Stock' : 'Out of Stock' }}
                                </td>
                                <td class="px-4 py-3 border">
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                        @csrf
                                        <button class="btn primary-btn px-3 py-1">
                                            Add to Cart
                                        </button>
                                    </form>
                                </td>
                                <td class="px-4 py-3 border">
                                    <form action="{{ route('wishlist.remove', $product->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-red-500 hover:text-red-700">
                                            <span class="icon_close text-xl"></span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @else
            <div class="text-center py-8 text-gray-600 text-lg">
                <p>Your wishlist is empty 🙁</p>
                <a href="{{ route('shop.index') }}" class="mt-3 inline-block primary-btn px-4 py-2">
                    Continue Shopping
                </a>
            </div>
        @endif

    </div>
</section>
<!-- Wishlist Section End -->

<!-- Search Model (optional) -->
<div class="search-model">
    <div class="h-100 d-flex align-items-center justify-content-center">
        <div class="search-close-switch">+</div>
        <form class="search-model-form">
            <input type="text" id="search-input" placeholder="Search here.....">
        </form>
    </div>
</div>
<!-- Search End -->

@endsection
