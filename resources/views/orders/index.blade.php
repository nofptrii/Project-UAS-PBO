@extends('layouts.main')

@section('title', 'My Orders')

@section('content')
<div class="container py-5">
    <h2 class="mb-3">My Orders</h2>
    <p class="text-muted">Lihat status pesanan kamu di sini.</p>

    @if($orders->count() === 0)
        <div class="alert alert-info">Belum ada pesanan.</div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th style="width:180px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $o)
                        @php
                            $status = $o->status;
                            $badge = match($status) {
                                'pending' => 'warning',
                                'paid' => 'primary',
                                'processing' => 'info',
                                'ready' => 'secondary',
                                'delivered' => 'success',
                                'cancelled' => 'danger',
                                default => 'dark',
                            };
                        @endphp
                        <tr>
                            <td>#{{ $o->id }}</td>
                            <td>{{ $o->created_at->format('d M Y H:i') }}</td>
                            <td>Rp {{ number_format($o->total, 0, ',', '.') }}</td>
                            <td><span class="badge text-bg-{{ $badge }}">{{ strtoupper($status) }}</span></td>
                            <td class="d-flex gap-2">
                                <a href="{{ route('orders.show', $o) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                <a href="{{ route('orders.invoice', $o) }}" class="btn btn-sm btn-outline-dark">Invoice</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $orders->links() }}
    @endif
</div>
@endsection