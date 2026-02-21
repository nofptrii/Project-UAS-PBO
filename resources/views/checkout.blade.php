@extends('layouts.main')

@section('title', 'Checkout')

@section('content')
<!-- Breadcrumb Begin -->
<div class="breadcrumb-option">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="breadcrumb__text">
                    <h2>Checkout</h2>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="breadcrumb__links">
                    <a href="{{ route('home') }}">Home</a>
                    <span>Checkout</span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->

<!-- Checkout Section Begin -->
<section class="checkout spad">
    <div class="container">
        <div class="checkout__form">

            {{-- ✅ Notifikasi error/sukses/validasi --}}
            @if (session('error'))
                <div class="alert alert-danger" style="margin-bottom: 15px;">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success" style="margin-bottom: 15px;">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" style="margin-bottom: 15px;">
                    <ul style="margin:0; padding-left: 18px;">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- ✅ Kalau cart kosong, kasih info --}}
            @if (empty(session('cart', [])))
                <div class="alert alert-warning" style="margin-bottom: 15px;">
                    Keranjang kamu masih kosong. Silakan tambah produk dulu ya.
                </div>
            @endif

            <form action="{{ route('checkout.process') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-lg-8 col-md-6">
                        <h6 class="checkout__title">Billing Details</h6>

                        <div class="row">
                            <div class="col-lg-6">
                                <div class="checkout__input">
                                    <p>First Name<span>*</span></p>
                                    <input type="text" name="first_name" value="{{ old('first_name') }}" required>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="checkout__input">
                                    <p>Last Name<span>*</span></p>
                                    <input type="text" name="last_name" value="{{ old('last_name') }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="checkout__input">
                            <p>Address<span>*</span></p>
                            <input type="text" name="address" value="{{ old('address') }}" required>
                        </div>

                        <div class="checkout__input">
                            <p>City<span>*</span></p>
                            <input type="text" name="city" value="{{ old('city') }}" required>
                        </div>

                        <div class="checkout__input">
                            <p>Phone<span>*</span></p>
                            <input type="text" name="phone" value="{{ old('phone') }}" required>
                        </div>

                        <div class="checkout__input">
                            <p>Email<span>*</span></p>
                            <input type="email" name="email" value="{{ old('email') }}" required>
                        </div>

                        <div class="checkout__input">
                            <p>Order Notes</p>
                            <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Notes about your order">
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="col-lg-4 col-md-6">
                        <div class="checkout__order">
                            <h6 class="order__title">Your order</h6>
                            <div class="checkout__order__products">Product <span>Total</span></div>

                            <ul class="checkout__total__products">
                                @php $subtotal = 0; @endphp

                                @forelse (session('cart', []) as $id => $item)
                                    @php
                                        $itemTotal = $item['price'] * $item['quantity'];
                                        $subtotal += $itemTotal;
                                    @endphp

                                    <li>
                                        {{ $item['name'] }} x{{ $item['quantity'] }}
                                        <span>Rp {{ number_format($itemTotal, 0, ',', '.') }}</span>
                                    </li>
                                @empty
                                    <li>
                                        Keranjang kosong
                                        <span>Rp 0</span>
                                    </li>
                                @endforelse
                            </ul>

                            <ul class="checkout__total__all">
                                <li>Subtotal <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span></li>
                                <li>Total <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span></li>
                            </ul>

                            {{-- ✅ disable kalau cart kosong --}}
                            <button type="submit" class="site-btn w-100" {{ empty(session('cart', [])) ? 'disabled' : '' }}>
                                PLACE ORDER
                            </button>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>
</section>
<!-- Checkout Section End -->

<!-- Search Begin -->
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