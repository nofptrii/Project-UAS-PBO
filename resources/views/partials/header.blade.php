<!-- Offcanvas Menu Begin -->
<div class="offcanvas-menu-overlay"></div>
<div class="offcanvas-menu-wrapper">
    <div class="offcanvas__cart">
        <div class="offcanvas__cart__links">
            <a href="#" class="search-switch"><img src="{{ asset('img/icon/search.png') }}" alt=""></a>

            @auth
                <a href="{{ route('wishlist.index') }}" class="relative">
                    <img src="{{ asset('img/icon/heart.png') }}" alt="">
                    <span class="absolute -top-1 -right-2 inline-flex items-center justify-center
                        w-4 h-4 text-[10px] font-bold text-white bg-red-600 rounded-full">
                        {{ session('wishlist') ? count(session('wishlist')) : 0 }}
                    </span>
                </a>
            @endauth
        </div>

        <div class="offcanvas__cart__item">
            @auth
                <a href="{{ route('cart.index') }}" class="relative">
                    <img src="{{ asset('img/icon/cart.png') }}" alt="">
                    <span class="absolute -top-1 -right-2 inline-flex items-center justify-center
                        w-4 h-4 text-[10px] font-bold text-white bg-amber-600 rounded-full">
                        {{ $cartCount ?? 0 }}
                    </span>
                </a>

                <div class="cart__price">
                    Cart: <span>Rp {{ number_format($cartTotal ?? 0, 0, ',', '.') }}</span>
                </div>
            @endauth
        </div>
    </div>

    <div class="offcanvas__logo">
        <a href="{{ route('home') }}"><img src="{{ asset('img/gifany.png') }}" alt="gifany"></a>
    </div>

    <div id="mobile-menu-wrap"></div>

    <div class="offcanvas__option">
        <ul>
            <li>IDR <span class="arrow_carrot-down"></span>
                <ul><li>IDR</li>
            </li>
            <li>ENG <span class="arrow_carrot-down"></span>
                <ul><li>IND</li><li>ENG</li></ul>
            </li>

            @guest
                <li><a href="{{ route('login') }}">Sign In</a></li>
                <li><a href="{{ route('register') }}">Sign Up</a></li>
            @endguest

            @auth
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" style="background:none; border:none; padding:0; margin:0; color:inherit; font:inherit;">
                            Logout
                        </button>
                    </form>
                </li>
            @endauth
        </ul>
    </div>
</div>
<!-- Offcanvas Menu End -->


<!-- Header Section Begin -->
<header class="header">
    <div class="header__top">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="header__top__inner">
                        <div class="header__top__left">
                            <ul>
                                <li>IDR<span class="arrow_carrot-down"></span>
                                </li>
                                <li>ENG <span class="arrow_carrot-down"></span>
                                    <ul><li>IND</li><li>ENG</li></ul>
                                </li>

                                @guest
                                    <li><a href="{{ route('login') }}">Sign In</a></li>
                                    <li><a href="{{ route('register') }}">Sign Up</a></li>
                                @endguest

                                @auth
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" style="background:none; border:none; padding:0; margin:0; color:inherit; font:inherit;">
                                                Logout
                                            </button>
                                        </form>
                                    </li>
                                @endauth
                            </ul>
                        </div>

                        <div class="header__logo">
                            <a href="{{ route('home') }}"><img src="{{ asset('img/gifany.png') }}" alt="gifany"></a>
                        </div>

                        <div class="header__top__right">
                            <div class="header__top__right__links">
                                <a href="#" class="search-switch"><img src="{{ asset('img/icon/search.png') }}" alt=""></a>

                                @auth
                                    <a href="{{ route('wishlist.index') }}" class="relative">
                                        <img src="{{ asset('img/icon/heart.png') }}" alt="">
                                        <span class="absolute -top-1 -right-2 inline-flex items-center justify-center
                                            w-4 h-4 text-[10px] font-bold text-white bg-red-600 rounded-full">
                                            {{ session('wishlist') ? count(session('wishlist')) : 0 }}
                                        </span>
                                    </a>

                                    <a href="{{ route('profile.index') }}">
                                        <img src="{{ Auth::user()->avatar_url }}?v={{ Auth::user()->updated_at->timestamp }}"
                                             alt="Profile"
                                             style="width:40px; height:40px; border-radius:50%; object-fit:cover;">
                                    </a>
                                @endauth
                            </div>

                            <div class="header__top__right__cart">
                                @auth
                                    <a href="{{ route('cart.index') }}" class="relative">
                                        <img src="{{ asset('img/icon/cart.png') }}" alt="">
                                        <span class="absolute -top-1 -right-2 inline-flex items-center justify-center
                                            w-4 h-4 text-[10px] font-bold text-white bg-amber-600 rounded-full">
                                            {{ $cartCount ?? 0 }}
                                        </span>
                                    </a>

                                    <div class="cart__price">
                                        Cart: <span>Rp {{ number_format($cartTotal ?? 0, 0, ',', '.') }}</span>
                                    </div>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="canvas__open"><i class="fa fa-bars"></i></div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <nav class="header__menu mobile-menu">
                    <ul>
                        <li class="{{ Request::is('home') ? 'active' : '' }}">
                            <a href="{{ route('home') }}">Home</a>
                        </li>

                        <li class="{{ Request::is('about') ? 'active' : '' }}">
                            <a href="{{ route('about') }}">About</a>
                        </li>

                        <li class="{{ Request::is('shop*') ? 'active' : '' }}">
                            <a href="{{ route('shop.index') }}">Shop</a>
                        </li>

                        <li class="dropdown">
                            <a href="javascript:void(0)">Pages</a>
                            <ul class="dropdown">
                                <li>
                                    <a href="{{ route('shop.show', \App\Models\Product::first()?->slug ?? 'produk-baru') }}">
                                        Shop Details
                                    </a>
                                </li>

                                @auth
                                    <li><a href="{{ route('cart.index') }}">Shopping Cart</a></li>
                                    <li><a href="{{ url('/checkout') }}">Check Out</a></li>
                                    <li><a href="{{ route('wishlist.index') }}"><i class="fa fa-heart"></i> Wishlist</a></li>
                                    <li><a href="{{ auth()->check() ? route('orders.index') : route('login') }}">My Orders</a></li>
                                @endauth

                                

                        <li class="{{ Request::is('contact') ? 'active' : '' }}">
                            <a href="{{ route('contact') }}">Contact</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</header>
<!-- Header Section End -->