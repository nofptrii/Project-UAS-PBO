@extends('layouts.main')

@section('title', 'Cart')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Shopping Cart</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (empty($cart))
        <div class="alert alert-warning">Your cart is empty.</div>
        <a href="{{ route('shop.index') }}" class="btn btn-dark">Back to Shop</a>
    @else
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th class="text-end">Price</th>
                        <th class="text-center">Qty</th>
                        <th class="text-end">Subtotal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp

                    @foreach ($cart as $item)
                        @php
                            $subtotal = $item['price'] * $item['qty'];
                            $total += $subtotal;
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ asset($item['image']) }}" width="70" height="70" style="object-fit:cover;border-radius:8px;">
                                    <div>
                                        <div class="fw-semibold">{{ $item['name'] }}</div>
                                    </div>
                                </div>
                            </td>

                            <td class="text-end">
                                Rp {{ number_format($item['price'], 0, ',', '.') }}
                            </td>

                            <td class="text-center">
                                {{ $item['qty'] }}
                            </td>

                            <td class="text-end fw-semibold">
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </td>

                            <td class="text-end">
                                <form method="POST" action="{{ route('cart.remove', $item['id']) }}">
                                    @csrf
                                    <button class="btn btn-sm btn-danger" type="submit">
                                        Remove
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end mt-4">
    <div style="min-width: 320px;">
        <div class="d-flex justify-content-between mb-2">
            <span class="fw-semibold">Total</span>
            <span class="fw-bold">Rp {{ number_format($total, 0, ',', '.') }}</span>
        </div>

        <div class="d-grid gap-2">
            <a href="{{ route('shop.index') }}" class="btn btn-outline-dark">
                Continue Shopping
            </a>

            <a href="{{ route('checkout.index') }}"
               class="btn btn-dark">
                Checkout
            </a>
        </div>
    </div>
</div>

    @endif
</div>
@endsection
