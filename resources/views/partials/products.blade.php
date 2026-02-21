<!-- Product Section Begin -->
<section class="product spad">
    <div class="container">
        <div class="row">

            {{-- Cek kalau $products ada --}}
            @isset($products)
                @forelse ($products as $product)
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                        <div class="product__item">

                            <!-- Gambar Produk -->
                            <div class="product__item__pic">
                                <img 
                                    src="{{ $product->image ? asset($product->image) : asset('img/shop/product-1.jpg') }}" 
                                    alt="{{ $product->name }}"
                                    style="width: 100%; height: 200px; object-fit: cover;"
                                >
                                 {{-- Badge Best Seller --}}
                                    @if(!empty($product->is_featured) && $product->is_featured == 1)
                                        <span class="badge badge-danger best-seller-badge">Best Seller</span>
                                    @endif
                                <div class="product__label">
                                    <span>{{ ucfirst(optional($product->category)->name ?? 'Tidak ada kategori') }}</span>
                                </div>
                            </div>
                            
                            <!-- Info Produk -->
                            <div class="product__item__text">
                                <h6>
                                    <a href="{{ route('shop.show', $product->slug) }}">
                                        {{ $product->name }}
                                    </a>
                                </h6>

                                <div class="product__item__price">
                                    Rp{{ number_format($product->price, 0, ',', '.') }}
                                </div>

                                <div class="cart_add">
                                    @auth
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-primary">
                                                Add to Cart
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('shop.show', $product->slug) }}">Detail</a>
                                    @endauth
                                </div>
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <div class="alert alert-warning">Tidak ada produk ditemukan.</div>
                    </div>
                @endforelse
            @else
                {{-- Kalau $products tidak tersedia --}}
                <div class="col-12 text-center">
                    <div class="alert alert-info">Produk tidak tersedia di halaman ini.</div>
                </div>
            @endisset

        </div>
    </div>
</section>
<!-- Product Section End -->