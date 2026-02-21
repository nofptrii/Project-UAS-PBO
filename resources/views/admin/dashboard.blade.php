@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container py-5">
    <h2>Admin Dashboard</h2>
    <p>Selamat datang di sistem admin!</p>

    <div class="mt-4">
        <a href="{{ route('admin.products.index') }}" class="btn btn-primary">
            Manage Products
        </a>

        <a href="{{ route('admin.storeSettings.dashboard') }}" class="btn btn-primary">
            Store Settings
        </a>

        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-primary ms-2">
            Manage Orders
        </a>
    </div>
</div>
@endsection
