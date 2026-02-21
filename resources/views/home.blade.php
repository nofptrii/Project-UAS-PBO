@extends('layouts.main')

@section('title', 'Home')

@section('content')
    @include('partials.hero')
    @include('partials.about')
    @include('partials.products')
    @include('partials.testimonial')
    <!-- Search Begin -->
<div class="search-model">
    <div class="h-100 d-flex align-items-center justify-content-center">
        <div class="search-close-switch">+</div>
        <form class="search-model-form">
            <input type="text" id="search-input" placeholder="Search here.....">
        </form>
    </div>
</div>
<!-- Search End -->

@endsection