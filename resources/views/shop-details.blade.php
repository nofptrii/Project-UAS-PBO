@extends('layouts.main')

@section('title', 'Shop Detail')

@section('content')

<!-- Breadcrumb -->
<div class="breadcrumb-option">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="breadcrumb__text">
                    <h2>{{ $product->name }}</h2>
                </div>
            </div>
            <div class="col-lg-6 text-end">
                <div class="breadcrumb__links">
                    <a href="{{ url('/home') }}">Home</a>
                    <a href="{{ route('shop.index') }}">Shop</a>
                    <span>{{ $product->name }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Product Detail Section -->
<section class="product-details spad">
    <div class="container">
        <div class="row">
            <!-- Gambar Produk -->
            <div class="col-lg-6">
                <img 
                    src="{{ $product->image ? asset($product->image) : asset('images/default-product.jpg') }}" 
                    class="img-fluid rounded shadow" 
                    alt="{{ $product->name }}"
                >
            </div>

            <!-- Info Produk -->
            <div class="col-lg-6">
                <div class="product__details__text">
                    <h3>{{ $product->name }}</h3>

                    <!-- Kategori Aman -->
                    <span class="badge bg-secondary">
                        {{ ucfirst(optional($product->category)->name ?? 'Tidak ada kategori') }}
                    </span>

                    <div class="product__details__price my-3">
                        <h4 class="text-danger">Rp{{ number_format($product->price, 0, ',', '.') }}</h4>
                    </div>

                    <p>{{ $product->description }}</p>

                    @auth
                <div class="product__details__button">

                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-dark me-2">
                            Add to Cart
                        </button>
                    </form>

                    <form action="{{ route('wishlist.add', $product->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger">
                            Add to Wishlist
                        </button>
                    </form>

                </div>
                @endauth

                    <a href="{{ route('shop.index') }}" class="btn btn-secondary mt-3">← Back to shop</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Products -->
<section class="related-products mt-5">
    <div class="container">
        <h4>Produk Serupa</h4>
        <div class="row">
            @forelse($relatedProducts as $related)
                <div class="col-md-3 mb-4">
                    <div class="card h-100">
                        <img 
                            src="{{ $related->image ? asset($related->image) : asset('images/default-product.jpg') }}" 
                            class="card-img-top" 
                            alt="{{ $related->name }}"
                        >
                        <div class="card-body">
                            <h6 class="card-title">{{ $related->name }}</h6>
                            <p class="card-text text-danger">Rp{{ number_format($related->price, 0, ',', '.') }}</p>
                            <a href="{{ route('shop.show', $related->slug) }}" class="btn btn-sm btn-outline-dark">Lihat</a>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted">Tidak ada produk serupa.</p>
            @endforelse
        </div>
    </div>
</section>

@endsection