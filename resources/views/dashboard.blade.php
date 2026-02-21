<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            {{-- Welcome Card --}}
            <div class="bg-white shadow-md rounded-lg px-6 py-5 mb-6">
                <h1 class="text-2xl font-bold text-gray-900">Hello, {{ Auth::user()->name }} 👋</h1>
                <p class="text-gray-600 mt-1">Selamat datang di dashboard toko kue kami!</p>
            </div>

            {{-- Info Boxes (contoh) --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                {{-- Box Jumlah Produk (contoh) --}}
                <div class="bg-indigo-50 p-4 rounded-lg shadow">
                    <h3 class="text-lg font-semibold text-indigo-700">Total Products</h3>
                    <p class="text-3xl font-bold text-indigo-900">11</p>
                </div>

                {{-- Box Wishlist (contoh) --}}
                <div class="bg-green-50 p-4 rounded-lg shadow">
                    <h3 class="text-lg font-semibold text-green-700">Wishlist Items</h3>
                    <p class="text-3xl font-bold text-green-900">0</p>
                </div>

            </div>

            {{-- Additional Section --}}
            <div class="mt-6 bg-white p-4 rounded-lg shadow">
                <p class="text-gray-700">Let's get started with managing your store!</p>
            </div>

        </div>
    </div>
</x-app-layout>
