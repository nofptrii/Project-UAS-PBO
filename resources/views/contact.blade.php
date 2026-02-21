@extends('layouts.main')

@section('title', 'Contact')

@section('content')
    <!-- Contact Section Begin -->
    <section class="contact spad">
        <div class="contact__address">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8 col-sm-11">
                    <div class="contact__address__item">
                        <h6>Contact Us</h6>
                        <ul>
                            <li>
                                <i class="fa fa-whatsapp" aria-hidden="true"></i>
                                <p>0813-8901-2149</p>
                            </li>
                            <li>
                                <i class="fa fa-instagram" aria-hidden="true"></i>
                                <p>@gifany.bakehouse</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Contact Section End -->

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