@extends('layouts.main')

@section('title', 'Order Detail')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="mb-0">Order #{{ $order->id }}</h2>
            <div class="text-muted">{{ $order->created_at->format('d M Y H:i') }}</div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('orders.invoice', $order) }}" class="btn btn-outline-dark">Invoice / Print</a>
            <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Kembali</a>
        </div>
    </div>

    @php
        $status = $order->status;
        $badge = match($status) {
            'pending' => 'warning',
            'paid' => 'primary',
            'processing' => 'info',
            'ready' => 'secondary',
            'delivered' => 'success',
            'cancelled' => 'danger',
            default => 'dark',
        };
        $steps = ['pending','paid','processing','ready','delivered'];
        $currentIndex = array_search($status, $steps);
    @endphp

    <div class="alert alert-light border">
        <b>Status:</b> <span class="badge text-bg-{{ $badge }}">{{ strtoupper($status) }}</span>

        <div class="mt-2 small text-muted">
            Tracking: 
            @foreach($steps as $i => $s)
                <span class="{{ ($currentIndex !== false && $i <= $currentIndex) ? 'fw-bold' : '' }}">
                    {{ strtoupper($s) }}
                </span>
                @if(!$loop->last) → @endif
            @endforeach
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Customer</div>
                <div class="card-body">
                    <div><b>{{ $order->full_name }}</b></div>
                    <div>Telp: {{ $order->phone }}</div>
                    <div>Alamat: {{ $order->address }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Metode</div>
                <div class="card-body">
                    <div>Shipping: <b>{{ $order->shipping_method }}</b></div>
                    <div>Payment: <b>{{ $order->payment_method }}</b></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-3">
        <div class="card-header">Item</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Produk</th>
                        <th class="text-end">Harga</th>
                        <th class="text-end">Qty</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $it)
                        <tr>
                            <td>{{ $it->product_name }}</td>
                            <td class="text-end">Rp {{ number_format($it->price, 0, ',', '.') }}</td>
                            <td class="text-end">{{ $it->qty }}</td>
                            <td class="text-end">Rp {{ number_format($it->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="3" class="text-end fw-bold">TOTAL</td>
                        <td class="text-end fw-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection