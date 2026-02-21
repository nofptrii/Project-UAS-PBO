@extends('layouts.main')

@section('title', 'Shopping Cart')

@section('content')
<!-- Breadcrumb Begin -->
<div class="breadcrumb-option">
    <div class="container">
        <div class="breadcrumb__text">
            <h2>Shopping Cart</h2>
            <div class="breadcrumb__links">
                <a href="{{ route('home') }}">Home</a>
                <span>Shopping cart</span>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->

<!-- Shopping Cart Section Begin -->
<section class="shopping-cart spad">
    <div class="container">
        @php $total = 0; @endphp

        @if (session('cart') && count(session('cart')) > 0)
        <form action="{{ route('cart.update') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-lg-8">
                    <div class="shopping__cart__table">
                        <table>
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach (session('cart') as $id => $item)
                                    @php
                                        $itemTotal = $item['price'] * $item['quantity'];
                                        $total += $itemTotal;
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="{{ asset('storage/' . $item['image']) }}" alt="" width="80">
                                                <div>
                                                    <h6 class="fw-bold mb-1">{{ $item['name'] }}</h6>
                                                    <span class="text-muted">${{ number_format($item['price'], 2) }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="quantity__item">
                                            <div class="quantity">
                                                <input type="number" name="quantities[{{ $id }}]" value="{{ $item['quantity'] }}" min="1" class="form-control w-50">
                                            </div>
                                        </td>
                                        <td class="cart__price">${{ number_format($itemTotal, 2) }}</td>
                                        <td class="cart__close">
                                            <a href="{{ route('cart.remove', $id) }}"><span class="icon_close"></span></a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="row mt-3">
                        <div class="col-lg-6">
                            <div class="continue__btn">
                                <a href="{{ route('shop.index') }}">Continue Shopping</a>
                            </div>
                        </div>
                        <div class="col-lg-6 text-end">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('cart.clear') }}" class="btn btn-sm btn-outline-danger">
                                    <i class="fa fa-trash"></i> Clear Cart
                                </a>
                                <button type="submit" class="btn btn-sm btn-outline-success">
                                    <i class="fa fa-refresh"></i> Update Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Sidebar -->
                <div class="col-lg-4">
                    <div class="cart__total">
                        <h6>Cart Total</h6>
                        <ul>
                            <li>Subtotal <span>${{ number_format($total, 2) }}</span></li>
                            <li>Total <span>${{ number_format($total, 2) }}</span></li>
                        </ul>
                        <a href="{{ route('checkout') }}" class="primary-btn">Proceed to Checkout</a>
                    </div>
                </div>
            </div>
        </form>
        @else
            <div class="alert alert-info text-center">Your cart is empty.</div>
        @endif
    </div>
</section>
<!-- Shopping Cart Section End -->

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