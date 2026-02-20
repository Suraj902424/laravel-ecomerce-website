<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('front-title', 'Ecommerce Store')</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('front-assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('front-assets/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('front-assets/css/elegant-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('front-assets/css/nice-select.css') }}">
    <link rel="stylesheet" href="{{ asset('front-assets/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('front-assets/css/slicknav.min.css') }}">
    <link rel="stylesheet" href="{{ asset('front-assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('front-assets/css/review.css') }}">
    
    <!-- Select2 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

    <style>
        /* FIXED Mobile Bottom Navigation - Ecommerce Style */
        .mobile-nav-fixed {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #fff;
            border-top: 1px solid #eee;
            z-index: 999;
            display: none;
            padding: 8px 0;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
        }
        
        .mobile-nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 1;
            text-decoration: none;
            color: #666;
            padding: 5px 10px;
            transition: all 0.3s;
        }
        
        .mobile-nav-item i {
            font-size: 20px;
            margin-bottom: 3px;
        }
        
        .mobile-nav-item.active,
        .mobile-nav-item:hover {
            color: #007bff;
        }
        
        .mobile-nav-item span {
            font-size: 11px;
            font-weight: 500;
        }
        
        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #ff4757;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Mobile Responsive */
        @media (max-width: 991px) {
            .mobile-nav-fixed { display: flex; }
            .header__menu.mobile-menu ul li { display: block !important; }
            .header__logo img { max-height: 40px !important; }
        }
        
        /* User Dropdown Fix */
        .header__top__hover.user-name:hover ul,
        .header__top__hover.user-name ul:hover {
            display: block !important;
        }
    </style>
</head>

<body>
    <!-- Preloader -->
    <div id="preloder">
        <div class="loader"></div>
    </div>

    <!-- ORIGINAL Offcanvas Menu (Keep Same) -->
    <div class="offcanvas-menu-overlay"></div>
    <div class="offcanvas-menu-wrapper">
        <div class="offcanvas__option">
            <div class="offcanvas__links">
                <a href="#">Sign in</a>
                <a href="#">FAQs</a>
            </div>
            <div class="offcanvas__top__hover">
                <span>Usd <i class="arrow_carrot-down"></i></span>
                <ul>
                    <li>USD</li>
                    <li>EUR</li>
                    <li>USD</li>
                </ul>
            </div>
        </div>
        <div class="offcanvas__nav__option">
            <a href="#" class="search-switch"><img src="{{ asset('front-assets/img/icon/search.png') }}" alt=""></a>
            <a href="#"><img src="{{ asset('front-assets/img/icon/heart.png') }}" alt=""></a>
            <a href="#"><img src="{{ asset('front-assets/img/icon/cart.png') }}" alt=""> <span>0</span></a>
            <div class="price">$0.00</div>
        </div>
        <div id="mobile-menu-wrap"></div>
        <div class="offcanvas__text">
            <p>Free shipping, 30-day return or refund guarantee.</p>
        </div>
    </div>

    <!-- ORIGINAL Header (Keep Exact Same Structure) -->
    <header class="header">
        <div class="header__top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 col-md-7">
                        <div class="header__top__left">
                            <p>Free shipping, 30-day return or refund guarantee.</p>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-5">
                        <div class="header__top__right">
                            <div class="header__top__hover user-name">
                                @if (auth()->check())
                                    <span>Hi, {{ explode(' ', auth()->user()->name)[0] }} <i class="arrow_carrot-down"></i></span>
                                    <ul class="py-2 profile-options">
                                        <li class="text-left">
                                            <a class="d-block w-100" href="{{ route('front.userProfile') }}">Profile</a>
                                        </li>
                                        <li class="text-left">
                                            <a class="d-block w-100" href="{{ route('front.orderList') }}">My Orders</a>
                                        </li>
                                        <li class="text-left">
                                            <a class="d-block w-100" href="{{ route('front.changePassword') }}">Change Password</a>
                                        </li>
                                        <li class="text-left">
                                            <a class="d-block w-100" href="{{ route('front.viewWishlist') }}">Wishlist</a>
                                        </li>
                                        <li class="text-left">
                                            <a class="d-block w-100" href="{{ route('front.logout') }}">Logout</a>
                                        </li>
                                    </ul>
                                @else 
                                    <span><a href="{{ route('front.userLogin') }}">Sign in</a></span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-3">
                    <div class="header__logo">
                        <a href="{{ route('front.home') }}">
                            <img src="{{ $globalSetting->logo_url }}" alt="{{ $globalSetting->website_name }}">
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <nav class="header__menu mobile-menu">
                        <ul>
                            <li class=""><a href="{{ route('front.home') }}">Home</a></li>
                            <li><a href="{{ route('front.shop') }}">Shop</a></li>
                            <li><a href="{{ route('front.about') }}">About Us</a></li>
                            <li><a href="{{ route('front.contact') }}">Contact</a></li>
                        </ul>
                    </nav>
                </div>
                <div class="col-lg-3 col-md-3">
                    <div class="header__nav__option">
                        <a href="javascript:void(0)" class="search-switch"><img src="{{ asset('front-assets/img/icon/search.png') }}" alt=""></a>
                        <a href="{{ route('front.viewWishlist') }}"><img src="{{ asset('front-assets/img/icon/heart.png') }}" alt=""></a>
                        
                        @php
                            use Gloudemans\Shoppingcart\Facades\Cart;
                            use Illuminate\Support\Facades\Auth;
                            $user = Auth::user();
                            if ($user) {
                                Cart::instance($user->id);
                            }
                            $cartContent = Cart::content();
                        @endphp
                        
                        @if($cartContent)
                            <a onclick="openCart()" id="cart-icon" class="cart-img position-relative" href="javascript:void(0)">
                                <img src="{{ asset('front-assets/img/icon/cart.png') }}" alt=""> 
                                <span class="cart-badge">{{ Cart::count() }}</span>
                                <div class="price ms-3">${{ cartTotal() }}</div>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
            <div class="canvas__open"><i class="fa fa-bars"></i></div>
        </div>
    </header>

    <!-- Main Content -->
    <div class="main position-relative">
        @yield('content')
    </div>

    <!-- 🔥 MOBILE BOTTOM NAVIGATION BAR (Fixed Position) 🔥 -->
    <div class="mobile-nav-fixed">
        <a href="{{ route('front.home') }}" class="mobile-nav-item {{ request()->routeIs('front.home') ? 'active' : '' }}">
            <i class="fa fa-home"></i>
            <span>Home</span>
        </a>
        <a href="{{ route('front.shop') }}" class="mobile-nav-item {{ request()->routeIs('front.shop*') ? 'active' : '' }}">
            <i class="fa fa-shopping-bag"></i>
            <span>Shop</span>
        </a>
        <a href="javascript:void(0)" onclick="openCart()" class="mobile-nav-item position-relative">
            <i class="fa fa-shopping-cart"></i>
            @if(Cart::count() > 0)
                <span class="cart-badge">{{ Cart::count() }}</span>
            @endif
            <span>Cart</span>
        </a>
        <a href="{{ route('front.viewWishlist') }}" class="mobile-nav-item">
            <i class="fa fa-heart"></i>
            <span>Wishlist</span>
        </a>
        <a href="{{ route('front.contact') }}" class="mobile-nav-item">
            <i class="fa fa-phone"></i>
            <span>Contact</span>
        </a>
    </div>

    <!-- Footer (Original) -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="footer__about">
                        <div class="footer__logo">
                            <a href="#"><img src="{{ asset('front-assets/img/footer-logo.png') }}" alt=""></a>
                        </div>
                        <p>The customer is at the heart of our unique business model, which includes design.</p>
                        <a href="#"><img src="{{ asset('front-assets/img/payment.png') }}" alt=""></a>
                    </div>
                </div>
                <div class="col-lg-2 offset-lg-1 col-md-3 col-sm-6">
                    <div class="footer__widget">
                        <h6>Shopping</h6>
                        <ul>
                            <li><a href="#">Clothing Store</a></li>
                            <li><a href="#">Trending Shoes</a></li>
                            <li><a href="#">Accessories</a></li>
                            <li><a href="#">Sale</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-6">
                    <div class="footer__widget">
                        <h6>Shopping</h6>
                        <ul>
                            <li><a href="#">Contact Us</a></li>
                            <li><a href="#">Payment Methods</a></li>
                            <li><a href="#">Delivary</a></li>
                            <li><a href="#">Return & Exchanges</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 offset-lg-1 col-md-6 col-sm-6">
                    <div class="footer__widget">
                        <h6>NewLetter</h6>
                        <div class="footer__newslatter">
                            <p>Be the first to know about new arrivals, look books, sales & promos!</p>
                            <form action="#">
                                <input type="text" placeholder="Your email">
                                <button type="submit"><span class="icon_mail_alt"></span></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="footer__copyright__text">
                        <p>Copyright © <span class="current-year"></span> All rights reserved</p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Search Modal (Original) -->
    <div class="search-model">
        <div class="h-100 d-flex align-items-center justify-content-center">
            <div class="search-close-switch">+</div>
            <form action="{{ route('front.shop') }}" method="get" class="search-model-form">
                <input type="text" name="keyword" value="{{ request('keyword') }}" id="search-input" placeholder="Search here.....">
            </form>
        </div>
    </div>

    <!-- Mini Cart (Original) -->
    @if($cartContent)
        <div class="mini-cart" id="mini-cart">
            @include('front.pages.layouts.mini-cart')
        </div>
    @endif

    <!-- Scripts (Original + Mobile Nav) -->
    <script src="{{ asset('front-assets/js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('front-assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('front-assets/js/jquery.nice-select.min.js') }}"></script>
    <script src="{{ asset('front-assets/js/jquery.nicescroll.min.js') }}"></script>
    <script src="{{ asset('front-assets/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('front-assets/js/jquery.countdown.min.js') }}"></script>
    <script src="{{ asset('front-assets/js/jquery.slicknav.js') }}"></script>
    <script src="{{ asset('front-assets/js/mixitup.min.js') }}"></script>
    <script src="{{ asset('front-assets/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('front-assets/js/main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.0/dist/JsBarcode.all.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

    <script>
        // Current Year
        document.querySelectorAll('.current-year').forEach(el => {
            el.textContent = new Date().getFullYear();
        });

        // CSRF Token
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });

        // Mobile Cart Function
        function openCart() {
            $('.mini-cart').addClass('active');
        }

        // Original Functions (Keep Same)
        function addToCart(id) {
            var quantity = $('#quantity-' + id).val();
            $.ajax({
                url: "{{ route('front.addToCart') }}",
                type: 'post',
                data: { id: id, quantity: quantity },
                dataType: 'json',
                success: function(response) {
                    alert(response.message);
                }
            });
        }

        function deleteItem(rowId) {
            if (confirm('Are you sure you want to delete this item from the cart?')) {
                $.ajax({
                    url: "{{ route('front.deleteCartItem') }}",
                    type: 'post',
                    data: { rowId: rowId },
                    dataType: 'json',
                    success: function(response) {
                        location.reload();
                    }
                });
            }
        }

        function whishlist(id) {
            $.ajax({
                url: "{{ route('front.addToWishlist') }}",
                type: 'post',
                data: { id: id },
                dataType: 'json',
                success: function(response) {
                    if (response.status == true) {
                        alert(response.message);
                        setTimeout(() => { location.reload(); }, 1000);
                    } else {
                        alert(response.message);
                    }
                }
            });
        }

        function removeWhishlist(id) {
            $.ajax({
                url: "{{ route('front.reomveWhishlistPro') }}",
                type: 'post',
                data: {id: id},
                dataType: 'json',
                success: function(response) {
                    if (response.status == true) {
                        alert(response.message);
                        setTimeout(() => { location.reload(); }, 1000);
                    } else {
                        alert(response.message);
                    }
                }
            });
        }
    </script>

    @yield('customJS')
</body>
</html>
