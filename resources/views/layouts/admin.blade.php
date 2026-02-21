<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head')
</head>
<body>

    {{-- ✅ Pakai header user (jadi ada login/logout dsb) --}}
    @include('partials.header')

    {{-- ✅ Tambahan bar admin kecil (biar jelas ini admin) --}}
    <div class="bg-light border-bottom">
        <div class="container py-2 d-flex justify-content-between align-items-center">
            <strong>Admin Panel</strong>

            <div class="d-flex gap-2">
                <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.products.index') }}">Products</a>
                <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.storeSettings.dashboard') }}">Store Settings</a>

                {{-- kalau sudah bikin orders --}}
                <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.orders.index') }}">Orders</a>
            </div>
        </div>
    </div>

    <main class="container py-5">
        @yield('content')
    </main>

    {{-- ❌ Footer user dihapus supaya bawahnya nggak aneh --}}
    @include('partials.scripts')
</body>
</html>