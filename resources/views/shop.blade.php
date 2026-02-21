@extends('layouts.main')

@section('title', 'Shop')

@section('content')

<!-- Breadcrumb -->
<div class="breadcrumb-option py-3 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Shop</h4>
            <nav>
                <a href="{{ route('home') }}" class="text-decoration-none text-muted me-2">Home</a>
                <span class="text-dark">/ Shop</span>
            </nav>
        </div>
    </div>
</div>

<!-- Shop Section -->
<section class="shop spad py-5">
    <div class="container">

        <!-- Filter Kategori & Search -->
        <form method="GET" action="{{ route('shop.index') }}" class="row g-3 mb-4">
            <div class="col-md-4">
                <select name="category" onchange="this.form.submit()" class="form-select">
                    <option value="">All Categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" {{ request('category') == $category->slug ? 'selected' : '' }}>
                            {{ ucfirst($category->name) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search product..."
                    value="{{ request('search') }}"
                >
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-dark w-100">Search</button>
            </div>
        </form>

        <!-- Produk -->
        <div class="row">
            @forelse ($products as $product)

                @php
                    $wishlistItems = session('wishlist', []);
                    $inWishlist = isset($wishlistItems[$product->id]);
                @endphp

                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="card h-100 shadow-sm border-0 position-relative">

                        <!-- Wishlist hanya muncul kalau user login -->
                        @auth
                            <div class="position-absolute top-0 end-0 m-2">
                                <form method="POST" action="{{ route('wishlist.add', $product->id) }}">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="btn btn-sm {{ $inWishlist ? 'btn-danger' : 'btn-light' }} rounded-circle"
                                        title="Add to wishlist"
                                    >
                                        <i class="fa fa-heart {{ $inWishlist ? 'text-white' : 'text-danger' }}"></i>
                                    </button>
                                </form>
                            </div>
                        @endauth

                        <img
                            src="{{ asset($product->image) }}"
                            class="card-img-top"
                            alt="{{ $product->name }}"
                            style="height: 200px; object-fit: cover;"
                        >

                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-secondary mb-2">
                                {{ ucfirst(optional($product->category)->name ?? 'Tidak ada kategori') }}
                            </span>

                            <h6 class="card-title">{{ $product->name }}</h6>

                            <p class="card-text text-danger fw-bold mb-3">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </p>

                            <!-- Tombol Detail (selalu muncul) -->
                            <a href="{{ route('shop.show', $product->slug) }}" class="btn btn-sm btn-outline-dark mb-2">
                                Detail
                            </a>

                            <!-- Tombol Add to Cart hanya untuk user yang login (POST) -->
                            @auth
                                <form method="POST" action="{{ route('cart.add', $product->id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-dark w-100">
                                        Add to Cart
                                    </button>
                                </form>
                            @endauth
                        </div>
                    </div>
                </div>

            @empty
                <div class="col-12">
                    <div class="alert alert-warning text-center">
                        No products found.
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="row mt-4">
            <div class="col-md-6">
                {{ $products->links() }}
            </div>

            <div class="col-md-6 text-end">
                <p class="mt-2">
                    Showing {{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }}
                    of {{ $products->total() }} results
                </p>
            </div>
        </div>

    </div>
</section>

@endsection
