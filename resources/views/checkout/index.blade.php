@extends('layouts.main')

@section('title', 'Checkout')

@section('content')
<div class="container py-8 mx-auto">

    <h2 class="text-2xl font-semibold mb-6">Checkout</h2>

    {{-- ERROR / PESAN --}}
    @if (session('error'))
        <div style="background:#ffe5e5;border:1px solid #ffb3b3;padding:12px;margin-bottom:15px;">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div style="background:#ffe5e5;border:1px solid #ffb3b3;padding:12px;margin-bottom:15px;">
            <b>Checkout gagal:</b>
            <ul style="margin:8px 0 0 18px;">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('checkout.process') }}" method="POST">
        @csrf

        {{-- Order Summary --}}
        <h3 class="text-lg font-semibold">Order Summary</h3>
        <div class="mb-4">
            @forelse ($cart as $item)
                @php
                    $qty = $item['qty'] ?? ($item['quantity'] ?? 0);
                    $price = $item['price'] ?? 0;
                @endphp
                <div class="flex justify-between border-b py-2">
                    <span>{{ $item['name'] }} x{{ $qty }}</span>
                    <span>Rp {{ number_format($price * $qty, 0, ',', '.') }}</span>
                </div>
            @empty
                <div style="padding:10px; border:1px solid #ddd;">
                    Keranjang kosong.
                </div>
            @endforelse

            <div class="flex justify-between font-bold mt-2">
                <span>Total</span>
                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
        </div>

        {{-- Customer Info --}}
        <h3 class="text-lg font-semibold">Customer Info</h3>
        <div class="grid grid-cols-1 gap-3 md:grid-cols-2 mb-4">
            <input type="text" name="fullname" value="{{ old('fullname') }}" placeholder="Full Name" class="border p-2" required>
            <input type="text" name="phone" value="{{ old('phone') }}" placeholder="Phone" class="border p-2" required>
            <input type="text" name="address" value="{{ old('address') }}" placeholder="Address" class="border p-2 md:col-span-2" required>
        </div>

        {{-- Shipping Method ✅ FIX DI SINI --}}
        <h3 class="text-lg font-semibold">Shipping Method</h3>
        <div class="mb-4">
            <label class="block">
                <input type="radio" name="shipping_method" value="delivery"
                    {{ old('shipping_method', 'delivery') == 'delivery' ? 'checked' : '' }} required>
                Delivery
            </label>
            <label class="block">
                <input type="radio" name="shipping_method" value="pickup"
                    {{ old('shipping_method') == 'pickup' ? 'checked' : '' }} required>
                Pickup
            </label>
        </div>

        {{-- Payment Method --}}
        <h3 class="text-lg font-semibold">Payment Method</h3>
        <div class="mb-4">
            <label class="block">
                <input type="radio" name="payment_method" value="bank_transfer"
                    {{ old('payment_method') == 'bank_transfer' ? 'checked' : '' }} required>
                Bank Transfer
            </label>
            <label class="block">
                <input type="radio" name="payment_method" value="midtrans"
                    {{ old('payment_method') == 'midtrans' ? 'checked' : '' }} required>
                Midtrans (Online)
            </label>
        </div>

        <button type="submit" class="px-4 py-2 bg-[#7C5645] text-white rounded hover:bg-[#6b4839]">
            Place Order
        </button>

    </form>
</div>
@endsection