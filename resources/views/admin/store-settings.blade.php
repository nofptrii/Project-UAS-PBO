@extends('layouts.admin')

@section('title', 'Store Settings')

@section('content')
<div class="container py-5">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="mb-1">Store Settings</h2>
            <p class="text-muted mb-0">Atur toko buka/tutup, pesan saat tutup, dan jadwal libur.</p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
            ← Kembali
        </a>
    </div>

    {{-- ALERT SUCCESS --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- ALERT ERROR GLOBAL --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <b>Gagal menyimpan.</b>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-4">

            <form method="POST" action="{{ route('admin.storeSettings.update') }}">
                @csrf

                {{-- Toggle buka/tutup --}}
                <div class="form-check form-switch mb-4">
                    {{-- IMPORTANT:
                        hidden input harus di ATAS checkbox supaya default 0,
                        dan kalau checkbox dicentang, nilai 1 yang dipakai.
                    --}}
                    <input type="hidden" name="is_open" value="0">

                    <input
                        class="form-check-input"
                        type="checkbox"
                        role="switch"
                        id="is_open"
                        name="is_open"
                        value="1"
                        {{ old('is_open', $setting->is_open) ? 'checked' : '' }}
                    >
                    <label class="form-check-label fw-semibold" for="is_open">
                        Toko Buka
                    </label>
                </div>

                <div class="row g-3">
                    {{-- Pesan saat tutup --}}
                    <div class="col-12">
                        <label class="form-label fw-semibold">Pesan saat tutup</label>
                        <input
                            type="text"
                            name="closed_message"
                            class="form-control @error('closed_message') is-invalid @enderror"
                            value="{{ old('closed_message', $setting->closed_message) }}"
                            placeholder="Contoh: Maaf toko sedang tutup, pre-order akan dibuka besok ya."
                        >
                        @error('closed_message')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tutup dari --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tutup dari</label>
                        <input
                            type="datetime-local"
                            name="closed_from"
                            class="form-control @error('closed_from') is-invalid @enderror"
                            value="{{ old('closed_from', optional($setting->closed_from)->format('Y-m-d\TH:i')) }}"
                        >
                        @error('closed_from')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Kosongkan jika tidak ada jadwal tutup.</div>
                    </div>

                    {{-- Tutup sampai --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tutup sampai</label>
                        <input
                            type="datetime-local"
                            name="closed_until"
                            class="form-control @error('closed_until') is-invalid @enderror"
                            value="{{ old('closed_until', optional($setting->closed_until)->format('Y-m-d\TH:i')) }}"
                        >
                        @error('closed_until')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Harus >= “Tutup dari”.</div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex gap-2">
                    <button class="btn btn-primary" type="submit">
                        Simpan
                    </button>

                    <a href="{{ route('admin.storeSettings.edit') }}" class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>
            </form>

        </div>
    </div>

</div>
@endsection
