@extends('layouts.admin')

@section('title', 'Order Detail')

@section('content')
<div class="container py-4">
  <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary mb-3">← Back</a>

  <h2>Order #{{ $order->id }}</h2>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
      </ul>
    </div>
  @endif

  <div class="card mb-3">
    <div class="card-body">
      <div><strong>Nama:</strong> {{ $order->full_name }}</div>
      <div><strong>Telp:</strong> {{ $order->phone }}</div>
      <div><strong>Alamat:</strong> {{ $order->address }}</div>
      <div><strong>Shipping:</strong> {{ $order->shipping_method }}</div>
      <div><strong>Payment:</strong> {{ $order->payment_method }}</div>
      <div><strong>Total:</strong> Rp {{ number_format($order->total, 0, ',', '.') }}</div>

      <form class="row g-2 mt-3" method="POST" action="{{ route('admin.orders.status', $order) }}">
        @csrf
        @method('PATCH')

        <div class="col-md-4">
          <label class="form-label">Status</label>
          <select name="status" class="form-select">
            @foreach($statuses as $st)
              <option value="{{ $st }}" @selected($order->status===$st)>{{ $st }}</option>
            @endforeach
          </select>
        </div>

        <div class="col-md-3 d-flex align-items-end">
          <button class="btn btn-primary w-100">Update Status</button>
        </div>

        <div class="col-md-5 d-flex align-items-end justify-content-end">
          <a class="btn btn-outline-dark" target="_blank" href="{{ route('admin.orders.invoice', $order) }}">
            Print Invoice
          </a>
        </div>
      </form>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><strong>Items</strong></div>
    <div class="card-body p-0">
      <table class="table mb-0">
        <thead>
          <tr>
            <th>Produk</th>
            <th>Harga</th>
            <th>Qty</th>
            <th>Subtotal</th>
          </tr>
        </thead>
        <tbody>
        @foreach($order->items as $it)
          <tr>
            <td>{{ $it->product_name }}</td>
            <td>Rp {{ number_format($it->price, 0, ',', '.') }}</td>
            <td>{{ $it->qty }}</td>
            <td>Rp {{ number_format($it->subtotal, 0, ',', '.') }}</td>
          </tr>
        @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection