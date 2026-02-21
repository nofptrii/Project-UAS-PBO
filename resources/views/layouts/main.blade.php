<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head')
</head>
<body>
    @include('partials.header')

    @auth
    @if (auth()->user()->is_admin)
        <li><a href="{{ route('admin.dashboard') }}">Admin Dashboard</a></li>
    @endif
@endauth


    <main>
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.scripts')
</body>
</html>