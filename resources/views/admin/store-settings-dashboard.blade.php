@extends('layouts.admin')

@section('title', 'Store Settings')

@section('content')
<div class="container py-5">
    <h2>Store Settings</h2>
    <p>Atur toko buka/tutup, pesan saat tutup, dan jadwal libur.</p>

    <div class="mt-4">
        <a href="{{ route('admin.storeSettings.edit') }}" class="btn btn-primary">
            Manage Store Settings
        </a>
    </div>
</div>
@endsection