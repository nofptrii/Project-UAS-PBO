@extends('layouts.admin')

@section('title', 'Orders')

@section('content')
<div class="container py-4">
  <h2>Orders</h2>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <form class="row g-2 mb-3" method="GET" action="{{ route('admin.orders.index') }}">
    <div class="col-md-3">
      <label class="form-label">Status</label>
      <select name="status" class="form-select">
        <option value="">-- Semua --</option>
        @foreach($statuses as $st)
          <option value="{{ $st }}" @selected(request('status')===$st)>{{ $st }}</option>
        @endforeach
      </select>
    </div>

    <div class="col-md-3">
      <label class="form-label">Dari</label>
      <input type="date" name="from" class="form-control" value="{{ request('from') }}">
    </div>

    <div class="col-md-3">
      <label class="form-label">Sampai</label>
      <input type="date" name="to" class="form-control" value="{{ request('to') }}">
    </div>

    <div class="col-md-3 d-flex align-items-end gap-2">
      <button class="btn btn-primary">Filter</button>
      <a class="btn btn-outline-secondary" href="{{ route('admin.orders.index') }}">Reset</a>
    </div>
  </form>

  <div class="card">
    <div class="card-body p-0">
      <table class="table mb-0">
        <thead>
          <tr>
            <th>#</th>
            <th>Nama</th>
            <th>Metode</th>
            <th>Total</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
        @forelse($orders as $o)
          <tr>
            <td>{{ $o->id }}</td>
            <td>{{ $o->full_name }}</td>
            <td>{{ $o->shipping_method }} / {{ $o->payment_method }}</td>
            <td>Rp {{ number_format($o->total, 0, ',', '.') }}</td>
            <td><span class="badge bg-secondary">{{ $o->status }}</span></td>
            <td>{{ $o->created_at->format('Y-m-d H:i') }}</td>
            <td class="text-end">
              <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.orders.show', $o) }}">Detail</a>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center p-3">Belum ada order.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="mt-3">
    {{ $orders->links() }}
  </div>
</div>
@endsection