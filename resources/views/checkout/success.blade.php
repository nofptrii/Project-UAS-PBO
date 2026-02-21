@extends('layouts.main')

@section('title', 'Order Success')

@section('content')
<div class="container py-8 mx-auto">

    @if(session('success'))
        <div style="background:#e7ffe7;border:1px solid #b8ffb8;padding:12px;margin-bottom:15px;">
            {{ session('success') }}
        </div>
    @endif

    @if(!isset($order) || !$order)
        <div style="background:#ffe5e5;border:1px solid #ffb3b3;padding:12px;">
            Data order tidak ditemukan.
        </div>
        <a href="{{ route('checkout.index') }}" style="display:inline-block;margin-top:10px;" class="px-4 py-2 bg-[#7C5645] text-white rounded">
            Kembali ke Checkout
        </a>
    @else
        <h2 style="font-size:24px;font-weight:700;">Terimakasih! ✅</h2>
        <p>Pesanan kamu berhasil dibuat.</p>

        <hr style="margin:15px 0;">

        {{-- Kamu belum punya kolom invoice_number, jadi pakai ID dulu --}}
        <p>No Invoice: <b>#{{ $order->id }}</b></p>
        <p>Tanggal: {{ $order->created_at->format('Y-m-d H:i') }}</p>
        <p>Nama: {{ $order->full_name }}</p>
        <p>Telp: {{ $order->phone }}</p>
        <p>Alamat: {{ $order->address }}</p>
        <p>Shipping: {{ $order->shipping_method }}</p>
        <p>Payment: {{ $order->payment_method }}</p>

        <hr style="margin:15px 0;">

        <h3 style="font-weight:700;">Detail Pesanan</h3>
        <table border="1" cellpadding="8" style="width:100%; border-collapse:collapse;">
            <thead>
                <tr>
                    <th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td>{{ $item->qty }}</td>
                        <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <h3 style="margin-top:12px;">Total: Rp {{ number_format($order->total, 0, ',', '.') }}</h3>

        <a href="{{ route('shop.index') }}" style="display:inline-block;margin-top:10px;" class="px-4 py-2 bg-[#7C5645] text-white rounded">
            Continue Shopping
        </a>
    @endif

</div>
@endsection