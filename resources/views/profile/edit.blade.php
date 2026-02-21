<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- START: TAMPILKAN FOTO PROFIL --}}
<div class="bg-white shadow sm:rounded-lg p-6 text-center">
    @if(Auth::user()->avatar)
        <img src="{{ asset(Auth::user()->avatar) }}"
             class="w-20 h-20 rounded-full mx-auto mb-4 object-cover"
             alt="Foto Profil">
    @else
        <img src="{{ asset('default-avatar.png') }}"
             class="w-20 h-20 rounded-full mx-auto mb-4 object-cover"
             alt="Foto Profil">
    @endif

    <p class="text-lg font-semibold">{{ Auth::user()->name }}</p>
    <p class="text-sm text-gray-600">{{ Auth::user()->email }}</p>
</div>
{{-- END: TAMPILKAN FOTO PROFIL --}}


            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
