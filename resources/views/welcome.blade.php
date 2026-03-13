<!DOCTYPE html>
<html lang="en">
<!--<< Header Area >>-->

<head>
    <!-- ========== Meta Tags ========== -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="gramentheme">
    <meta name="description" content="Web hosting & WHMCS Html Template ">
    <!-- ======== Page title ============ -->
    <title>Web hosting & WHMCS Html Template </title>
    <!--<< Favcion >>-->
    <link rel="shortcut icon" href="{{ asset('assets/img/logo/digitalinity-icon.png') }}">
    <!--<< Bootstrap min.css >>-->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <!--<< All Min Css >>-->
    <link rel="stylesheet" href="{{ asset('assets/css/all.min.css') }}">
    <!--<< Animate.css >>-->
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
    <!--<< Magnific Popup.css >>-->
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}">
    <!--<< MeanMenu.css >>-->
    <link rel="stylesheet" href="{{ asset('assets/css/meanmenu.css') }}">
    <!--<< Swiper Bundle.css >>-->
    <link rel="stylesheet" href="{{ asset('assets/css/swiper-bundle.min.css') }}">
    <!--<< Nice Select.css >>-->
    <link rel="stylesheet" href="{{ asset('assets/css/nice-select.css') }}">
    <!--<< Color.css >>-->
    <link rel="stylesheet" href="{{ asset('assets/css/color.css') }}">
    <!--<< Main.css >>-->
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
</head>

<body>

    <!--<< Mouse Cursor Start >>-->
    <div class="mouse-cursor cursor-outer"></div>
    <div class="mouse-cursor cursor-inner"></div>

    <!-- Offcanvas Area Start -->
    <div class="fix-area">
        <div class="offcanvas__info">
            <div class="offcanvas__wrapper">
                <div class="offcanvas__content">
                    <div class="offcanvas__top mb-5 d-flex justify-content-between align-items-center">
                        <div class="offcanvas__logo">
                            <a href="index.html">
                                <img src="{{ asset('assets/img/logo/black-logo.svg') }}" alt="logo-img">
                            </a>
                        </div>
                        <div class="offcanvas__close">
                            <button>
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <p class="text d-none d-xl-block">
                        Nullam dignissim, ante scelerisque the is euismod fermentum odio sem semper the is erat, a
                        feugiat leo urna eget eros. Duis Aenean a imperdiet risus.
                    </p>
                    <div class="mobile-menu fix mb-3"></div>
                    <div class="offcanvas__contact">
                        <h4>Contact Info</h4>
                        <ul>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon">
                                    <i class="fal fa-map-marker-alt"></i>
                                </div>
                                <div class="offcanvas__contact-text">
                                    <a target="_blank" href="#">Main Street, Melbourne, Australia</a>
                                </div>
                            </li>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon mr-15">
                                    <i class="fal fa-envelope"></i>
                                </div>
                                <div class="offcanvas__contact-text">
                                    <a href="mailto:info@example.com"><span
                                            class="mailto:info@example.com">info@example.com</span></a>
                                </div>
                            </li>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon mr-15">
                                    <i class="fal fa-clock"></i>
                                </div>
                                <div class="offcanvas__contact-text">
                                    <a target="_blank" href="#">Mod-friday, 09am -05pm</a>
                                </div>
                            </li>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon mr-15">
                                    <i class="far fa-phone"></i>
                                </div>
                                <div class="offcanvas__contact-text">
                                    <a href="tel:+11002345909">+11002345909</a>
                                </div>
                            </li>
                        </ul>
                        <div class="header-button mt-4">
                            <a href="contact.html" class="theme-btn text-center">
                                Get A Quote <i class="fa-solid fa-arrow-right-long"></i>
                            </a>
                        </div>
                        <div class="social-icon d-flex align-items-center">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-youtube"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="offcanvas__overlay"></div>

    <!-- Header Section Start -->
    <header class="header-section-1">
        <div class="header-top">
            <div class="container">
                <div class="header-top-wrapper">
                    <ul class="contact-list">
                        <li>
                            <i class="far fa-envelope"></i>
                            <a href="mailto:info@example.com">info@example.com</a>
                        </li>
                        <li>
                            <i class="fa-regular fa-phone"></i>
                            <a href="tel:+20866660112">+208-6666-0112</a>
                        </li>
                    </ul>
                    <p>Hostech Flash Discount: Starting at <b>$3.49/mo</b> for a Limited time</p>
                    <ul class="list">
                        <li><i class="fa-light fa-comments"></i><a href="contact.html">Live Chat</a></li>
                        @auth
                            @if(Auth::user()->role === 'admin')
                                <li><i class="fa-light fa-user"></i><a href="/admin">Dashboard (Admin)</a></li>
                            @else
                                <li><i class="fa-light fa-user"></i><a href="#">My Account</a></li>
                            @endif
                            <li>
                                <i class="fa-light fa-sign-out"></i>
                                <a href="#"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                                <form id="logout-form" action="{{ route('member.logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        @else
                            <li><i class="fa-light fa-user"></i>
                                <a href="/login">
                                    Login
                                </a>
                            </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </div>
        <div id="header-sticky" class="header-1">
            <div class="container">
                <div class="mega-menu-wrapper">
                    <div class="header-main">
                        <div class="header-left">
                            <div class="logo">
                                <a href="index.html" class="header-logo">
                                    <img src="{{ asset('assets/img/logo/white-logo.svg') }}" alt="logo-img">
                                </a>
                                <a href="index.html" class="header-logo-2">
                                    <img src="{{ asset('assets/img/logo/black-logo.svg') }}" alt="logo-img">
                                </a>
                            </div>
                        </div>
                        <div class="header-right d-flex justify-content-end align-items-center">
                            <div class="mean__menu-wrapper">
                                <div class="main-menu">
                                    <nav id="mobile-menu">
                                        <ul>
                                            @foreach($menus as $menu)
                                                @if($menu->children->isNotEmpty())
                                                    <li class="has-dropdown">
                                                        <a href="{{ url($menu->url ?? '#') }}">
                                                            {{ $menu->name }}
                                                            <i class="fas fa-angle-down"></i>
                                                        </a>
                                                        <ul class="submenu">
                                                            @foreach($menu->children as $child)
                                                                <li><a href="{{ url($child->url ?? '#') }}">{{ $child->name }}</a>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    </li>
                                                @else
                                                    <li><a href="{{ url($menu->url ?? '#') }}">{{ $menu->name }}</a></li>
                                                @endif
                                            @endforeach
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                            <a href="#0" class="search-trigger search-icon"><i class="fal fa-search"></i></a>
                            <div class="header__hamburger d-xl-block my-auto">
                                <div class="sidebar__toggle">
                                    <i class="fas fa-bars"></i>
                                </div>
                            </div>
                            <div class="header-button">
                                <a href="contact.html" class="theme-btn">
                                    get Started
                                    <i class="fa-solid fa-arrow-right-long"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- Modal Version 1 -->
    <div class="modal modal-common-wrap fade" id="exampleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body d-md-flex d-grid gap-md-0 gap-5 align-items-center">
                    <div class="modal-common-content">
                        <div class="box">
                            <h2>
                                welcome back!
                            </h2>
                            <form action="{{ route('member.login') }}" method="POST" class="login-from">
                                @csrf
                                <div class="form-grp cmn-mb">
                                    <input type="email" name="email" placeholder="Email Address" required>
                                </div>
                                <div class="form-grp">
                                    <input type="password" name="password" placeholder="Enter Password" required>
                                </div>
                                <div
                                    class="d-flex forgot-inner-area cmn-mb justify-content-between gap-2 flex-wrap align-items-center">
                                    <div class="form-check checkmark-inner">
                                        <input class="form-check-input" type="checkbox" name="remember"
                                            id="flexCheckChecked">
                                        <label class="form-check-label" for="flexCheckChecked">
                                            Remember me
                                        </label>
                                    </div>
                                </div>
                                <button type="submit" class="theme-btn w-100">
                                    <span>
                                        Log in
                                    </span>
                                </button>
                            </form>
                            <span class="orting-badge">
                                Or
                            </span>
                            <div class="d-grid gap-3">
                                <a href="#" class="cmn-social">
                                    <img src="{{ asset('assets/img/sign/google.png') }}" alt="img">
                                    Continue With Google
                                </a>
                                <a href="#" class="cmn-social">
                                    <img src="{{ asset('assets/img/sign/fb.png') }}" alt="img">
                                    continue with facebook
                                </a>
                            </div>
                            <div class="form-check d-flex align-items-center gap-2 from-customradio">
                                <input class="form-check-input" type="radio" name="flexRadioDefault"
                                    id="flexRadioDefault1">
                                <label class="form-check-label" for="flexRadioDefault1">
                                    i accept your terms & conditions
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-right-thumb position-relative text-center">
                        <img src="{{ asset('assets/img/sign/login.png') }}" alt="img">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search Area Start -->
    <div class="search-wrap">
        <div class="search-inner">
            <i class="fas fa-times search-close" id="search-close"></i>
            <div class="search-cell">
                <form method="get">
                    <div class="search-field-holder">
                        <input type="search" class="main-search-input" placeholder="Search...">
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Hero Section Start -->
    <section class="hero-section hero-1 bg-cover fix" style="background-image: url('assets/img/hero/hero-bg-1.jpg');">
        <div class="circle-shape-left">
            <img src="{{ asset('assets/img/hero/hero-1-circle-left.png') }}" alt="shape-img">
        </div>
        <div class="circle-shape-right">
            <img src="{{ asset('assets/img/hero/hero-1-circle-right.png') }}" alt="shape-img">
        </div>
        <div class="dot-left">
            <img src="{{ asset('assets/img/hero/hero-1-dot-left.png') }}" alt="img">
        </div>
        <div class="dot-right">
            <img src="{{ asset('assets/img/hero/hero-1-dot-right.png') }}" alt="img">
        </div>
        <div class="hero-social">
            <span>Follow on</span>
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
            <a href="#"><i class="fa-brands fa-youtube"></i></a>
        </div>
        <div class="container">
            <div class="row g-4 justify-content-between">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <span class="sub-text wow fadeInUp">
                            <img src="{{ asset('assets/img/hero/activity.png') }}" alt="img" class="me-2">
                            Everything You Need to Create a Website
                        </span>
                        <h1 class="wow fadeInUp" data-wow-delay=".3s">
                            Upgrade To Fastest Cloud Hosting Today
                        </h1>
                        <h6 class="wow fadeInUp" data-wow-delay=".5s">Unlimited storage, unmetered bandwidth, unbeatable
                            hosting. <br> This gator’s got ya covered.</h6>
                        <div class="hero-author">
                            <a href="index.html" class="theme-btn bg-color-2 wow fadeInUp" data-wow-delay=".7s">
                                Start Free <i class="fas fa-long-arrow-alt-right"></i>
                            </a>
                            <div class="author-content wow fadeInUp" data-wow-delay=".9s;">
                                <img src="{{ asset('assets/img/hero/author-img.png') }}" alt="author-img">
                                <div class="content">
                                    <div class="star">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="far fa-star"></i>
                                    </div>
                                    <p class="text-white">450+ reviews</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 wow fadeInUp" data-wow-delay=".4s">
                    <div class="hero-image">
                        <img src="{{ asset('assets/img/hero/hero-llustration.png') }}" alt="img">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Doming Name Section Start -->
    <section class="doming-name-area section-padding pt-0">
        <div class="container">
            <div class="doming-name-wrapper">
                <h3 class="text-white wow fadeInUp" data-wow-delay=".3s">Find Your Perfect Domain Name</h3>
                <form action="#" class="doming-input-form wow fadeInUp" data-wow-delay=".5s">
                    <div class="doming-input">
                        <input type="text" placeholder="domain.com">
                        <button class="theme-btn bg-color-2" type="submit">Search Now</button>
                        <div class="select-area">
                            <select name="cate" class="category">
                                <option value="1">
                                    .com
                                </option>
                                <option value="1">
                                    .net
                                </option>
                                <option value="1">
                                    .info
                                </option>
                                <option value="1">
                                    .store
                                </option>
                            </select>
                        </div>
                    </div>
                </form>
                <ul class="doming-list">
                    <li class="wow fadeInUp" data-wow-delay=".2s">
                        <span>.com</span>
                        $9.95
                    </li>
                    <li class="wow fadeInUp" data-wow-delay=".4s">
                        <span>.Info</span>
                        $11.99
                    </li>
                    <li class="wow fadeInUp" data-wow-delay=".6s">
                        <span>.Net</span>
                        $8.95
                    </li>
                    <li class="wow fadeInUp" data-wow-delay=".8s">
                        <span>.Store</span>
                        $10.50
                    </li>
                    <li class="wow fadeInUp" data-wow-delay=".9s">
                        <span>.ORG</span>
                        $11.95
                    </li>
                </ul>
            </div>
        </div>
    </section>
    <!-- Hosting Section Start -->
    <section class="hosting-section fix section-padding pt-0">
        <div class="container">
            <div class="section-title-area">
                <div class="section-title">
                    <span class="wow fadeInUp">Best hosting</span>
                    <h2 class="wow fadeInUp" data-wow-delay=".3s">Discover Most Powerful Web <br> Hosting Features</h2>
                </div>
                <a href="vps-hosting.html" class="theme-btn wow fadeInUp" data-wow-delay=".5s">Explore More <i
                        class="fas fa-long-arrow-alt-right"></i>
                </a>
            </div>
            <div class="row">
                @foreach($features as $feature)
                    <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".3s">
                        <div class="hosting-inner-items responsive-style"
                            style="background-image: url('assets/img/hosting/card-bg.png');">
                            <div class="icon">
                                @if($feature->icon)
                                    <img src="{{ Storage::url($feature->icon) }}" alt="img" style="max-height: 50px;">
                                @else
                                    <img src="{{ asset('assets/img/hosting/icon-1.png') }}" alt="img">
                                @endif
                            </div>
                            <div class="content">
                                <h3><a href="#">{{ $feature->title }}</a></h3>
                                <p>
                                    {{ $feature->description }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- Pricing Section Start -->
    <section class="pricing-section fix section-padding section-bg">
        <div class="container">
            <div class="section-title text-center">
                <span class="style-border wow fadeInUp">Pricing Plans</span>
                <h2 class="wow fadeInUp" data-wow-delay=".3s">Get the More Powerful With Hostech <br> Website Hosting
                    Plans</h2>
            </div>
            <div class="pricing-tab-header">
                <div class="arrow-shape">
                    <img src="{{ asset('assets/img/arrow.png') }}" alt="img">
                </div>
                <ul class="nav" role="tablist">
                    <li class="nav-item wow fadeInUp" data-wow-delay=".3s" role="presentation">
                        <a href="#monthly" data-bs-toggle="tab" class="nav-link active" aria-selected="true" role="tab">
                            Monthly
                        </a>
                    </li>
                    <li class="nav-item wow fadeInUp" data-wow-delay=".5s" role="presentation">
                        <a href="#yearly" data-bs-toggle="tab" class="nav-link" aria-selected="false" role="tab"
                            tabindex="-1">
                            Yearly
                        </a>
                    </li>
                </ul>
                <div class="save-text">
                    Save 25%
                </div>
            </div>
            <div class="tab-content">
                <div id="monthly" class="tab-pane fade show active" role="tabpanel">
                    <div class="row">
                        @foreach($products as $product)
                            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp">
                                <div
                                    class="pricing-card-items responsive-pricing-style {{ $product->is_popular ? 'active' : '' }}">
                                    <div class="wing-shape">
                                        <img src="{{ asset('assets/img/wing-shape.png') }}" alt="img">
                                    </div>
                                    <div class="icon">
                                        <img src="{{ asset('assets/img/pricing/icon-1.png') }}" alt="img">
                                    </div>
                                    <div class="pricing-bg">
                                        <img src="{{ asset('assets/img/pricing/pricing-shape.png') }}" alt="img">
                                    </div>
                                    <div class="pricing-header">
                                        <div class="price-content">
                                            <h3>{{ $product->name }}</h3>
                                            <p>{{ $product->description }}</p>
                                        </div>
                                        <h2>${{ $product->price_monthly }}</h2>
                                    </div>
                                    <ul class="pricing-list">
                                        @php $feats = is_array($product->features) ? $product->features : json_decode($product->features, true) ?? []; @endphp
                                        @foreach($feats as $feat)
                                            <li>
                                                <i class="fa-solid fa-check"></i>
                                                {{ $feat }}
                                            </li>
                                        @endforeach
                                    </ul>
                                    <div class="pricing-button">
                                        <a href="contact.html" class="theme-btn">
                                            get Started Now <i class="fas fa-long-arrow-alt-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div id="yearly" class="tab-pane fade" role="tabpanel">
                    <div class="row">
                        @foreach($products as $product)
                            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp">
                                <div
                                    class="pricing-card-items responsive-pricing-style {{ $product->is_popular ? 'active' : '' }}">
                                    <div class="wing-shape">
                                        <img src="{{ asset('assets/img/wing-shape.png') }}" alt="img">
                                    </div>
                                    <div class="icon">
                                        <img src="{{ asset('assets/img/pricing/icon-1.png') }}" alt="img">
                                    </div>
                                    <div class="pricing-bg">
                                        <img src="{{ asset('assets/img/pricing/pricing-shape.png') }}" alt="img">
                                    </div>
                                    <div class="pricing-header">
                                        <div class="price-content">
                                            <h3>{{ $product->name }}</h3>
                                            <p>{{ $product->description }}</p>
                                        </div>
                                        <h2>${{ $product->price_yearly }}</h2>
                                    </div>
                                    <ul class="pricing-list">
                                        @php $feats = is_array($product->features) ? $product->features : json_decode($product->features, true) ?? []; @endphp
                                        @foreach($feats as $feat)
                                            <li>
                                                <i class="fa-solid fa-check"></i>
                                                {{ $feat }}
                                            </li>
                                        @endforeach
                                    </ul>
                                    <div class="pricing-button">
                                        <a href="contact.html" class="theme-btn">
                                            get Started Now <i class="fas fa-long-arrow-alt-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="pricing-title wow fadeInUp" data-wow-delay=".4s">
                <p>Cost-effective hosting that delivers secure, reliable performance. </p>
                <a href="pricing.html" class="theme-btn">See all plan & details</a>
            </div>
        </div>
    </section>
    <!-- Cta Contact Section Start -->
    <section class="cta-contct-section section-padding bg-cover fix"
        style="background-image: url('assets/img/cta/cta-conact-bg.jpg');">
        <div class="container">
            <div class="row g-4 justify-content-between align-items-center">
                <div class="col-xl-8 col-lg-7">
                    <div class="cta-contact-left">
                        <div class="section-title">
                            <span class="white-text wow fadeInUp">Contact Us</span>
                            <h2 class="text-white wow fadeInUp" data-wow-delay=".3s">24/7 Customer Support Here to
                                Assist <br> You Every Step of the
                                Way
                            </h2>
                        </div>
                        <a href="contact.html" class="theme-btn bg-color-2 mt-4 mt-md-0 wow fadeInUp"
                            data-wow-delay=".5s">WhatsApp Now <i class="fas 
                                fa-long-arrow-alt-right"></i></a>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-5 wow fadeInUp" data-wow-delay=".4s">
                    <div class="cta-contact-image">
                        <img src="{{ asset('assets/img/cta-man.png') }}" alt="img">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Brand Section Start -->
    <div class="brand-section pt-100 pb-0">
        <div class="container">
            <div class="swiper brand-slider bor-bottom pb-100 pt-0">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="brand-img center">
                            <img src="{{ asset('assets/img/brand/indieplex.png') }}" alt="img">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-img center">
                            <img src="{{ asset('assets/img/brand/nextech.png') }}" alt="img">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-img center">
                            <img src="{{ asset('assets/img/brand/techbox.png') }}" alt="img">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-img center">
                            <img src="{{ asset('assets/img/brand/wattse.png') }}" alt="img">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-img center">
                            <img src="{{ asset('assets/img/brand/chatbot.png') }}" alt="img">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-img center">
                            <img src="{{ asset('assets/img/brand/indieplex.png') }}" alt="img">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Hosting Section Start -->
    <section class="hosting section-padding fix">
        <div class="container">
            <div class="hosting-wrapper">
                <div class="row g-4 justify-content-between align-items-center">
                    <div class="col-lg-6">
                        <div class="hosting-content">
                            <div class="section-title">
                                <span class="wow fadeInUp">Best hosting</span>
                                <h2 class="wow fadeInUp" data-wow-delay=".3s">Get Started Fast & Easily with Best
                                    Hosting</h2>
                            </div>
                            <div class="hosting-items wow fadeInUp mt-4 mt-md-0" data-wow-delay=".5s">
                                <div class="icon">
                                    <img src="{{ asset('assets/img/hosting/icon-9.png') }}" alt="img">
                                </div>
                                <div class="content">
                                    <h4>Better Security and faster Server</h4>
                                    <p>Cursus libero sit amet ultrices. Nullam sit amet ornare neque duis vitae congue
                                        ante, nec tempus quam. Donec non.</p>
                                </div>
                            </div>
                            <div class="hosting-items wow fadeInUp" data-wow-delay=".7s">
                                <div class="icon">
                                    <img src="{{ asset('assets/img/hosting/icon-10.png') }}" alt="img">
                                </div>
                                <div class="content">
                                    <h4>Better Security and faster Server</h4>
                                    <p>Cursus libero sit amet ultrices. Nullam sit amet ornare neque duis vitae congue
                                        ante, nec tempus quam. Donec non.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5 wow fadeInUp" data-wow-delay=".4s">
                        <div class="hosting-image">
                            <img src="{{ asset('assets/img/hosting/hosting.png') }}" alt="img">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Testimonial Section Start -->
    <section class="testimonial-section fix section-padding bg-cover"
        style="background-image: url('assets/img/section-bg.jpg');">
        <div class="container">
            <div class="section-title-area">
                <div class="section-title">
                    <span class="white-text wow fadeInUp">Testimonials</span>
                    <h2 class="text-white wow fadeInUp" data-wow-delay=".3s">Latest Clients Feedback</h2>
                </div>
                <div class="array-button wow fadeInUp" data-wow-delay=".5s">
                    <button class="array-prev"><i class="fa-solid fa-arrow-left-long"></i></button>
                    <button class="array-next"><i class="fa-solid fa-arrow-right-long"></i></button>
                </div>
            </div>
            <div class="tesimonial-wrapper">
                <div class="swiper testimonial-slider">
                    <div class="swiper-wrapper">
                        @foreach($testimonials as $testimonial)
                            <div class="swiper-slide">
                                <div class="testimonial-card-items">
                                    <div class="star">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $testimonial->rating)
                                                <i class="fa-solid fa-star"></i>
                                            @else
                                                <i class="fa-regular fa-star"></i>
                                            @endif
                                        @endfor
                                    </div>
                                    <div class="icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="44" height="33" viewBox="0 0 44 33"
                                            fill="none">
                                            <path
                                                d="M16 16.2929L0.5 31.7929V0.5H16V16.2929ZM43.5 16.2929L28 31.7929V0.5H43.5V16.2929Z"
                                                stroke="white" />
                                        </svg>
                                    </div>
                                    <div class="client-image bg-cover"
                                        style="background-image: url('{{ $testimonial->avatar ? Storage::url($testimonial->avatar) : asset('assets/img/testimonial/client-1.jpg') }}');">
                                        <div class="circle-shape">
                                            <img src="{{ asset('assets/img/testimonial/circle.png') }}" alt="">
                                        </div>
                                    </div>
                                    <p>
                                        {{ $testimonial->content }}
                                    </p>
                                    <div class="client-info">
                                        <h4>{{ $testimonial->client_name }}</h4>
                                        <span>{{ $testimonial->company }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
    </section>
    <!-- Faq Section Start -->
    <section class="faq-section fix section-padding">
        <div class="container">
            <div class="faq-wrapper">
                <div class="row g-4">
                    <div class="col-lg-6 wow fadeInUp" data-wow-delay=".3s">
                        <div class="faq-image">
                            <img src="{{ asset('assets/img/faq.png') }}" alt="img">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="faq-content">
                            <div class="section-title">
                                <span class="wow fadeInUp">FAQ’S</span>
                                <h2 class="wow fadeInUp" data-wow-delay=".3s">
                                    Prioritize Your Site’s Safety and Security
                                </h2>
                            </div>
                            <div class="faq-accordion mt-4 mt-md-0">
                                <div class="accordion" id="accordion">
                                    @foreach($faqs as $faq)
                                        <div class="accordion-item wow fadeInUp" data-wow-delay=".3s">
                                            <h5 class="accordion-header">
                                                <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}"
                                                    type="button" data-bs-toggle="collapse"
                                                    data-bs-target="#faq{{ $loop->iteration }}"
                                                    aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                                                    aria-controls="faq{{ $loop->iteration }}">
                                                    {{ $faq->question }}
                                                </button>
                                            </h5>
                                            <div id="faq{{ $loop->iteration }}"
                                                class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}"
                                                data-bs-parent="#accordion">
                                                <div class="accordion-body">
                                                    {{ $faq->answer }}
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- News Section Start -->
    <section class="news-section fix section-padding section-bg">
        <div class="container">
            <div class="section-title-area">
                <div class="section-title">
                    <span class="wow fadeInUp">Our News</span>
                    <h2 class="wow fadeInUp" data-wow-delay=".3s">Explore Latest News</h2>
                </div>
                <a href="news.html" class="theme-btn wow fadeInUp" data-wow-delay=".5s">See All More <i
                        class="fas fa-long-arrow-alt-right"></i></a>
            </div>
            <div class="row">
                <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".3s">
                    <div class="news-card-items">
                        <div class="news-image">
                            <img src="{{ asset('assets/img/news/01.jpg') }}" alt="news-img">
                        </div>
                        <div class="news-content">
                            <div class="post-list">
                                <span>Shared Hosting</span>
                                <p>MARCH 24, 2024</p>
                            </div>
                            <h3>
                                <a href="news-details.html">Attentive was born in 2015 help sales teams</a>
                            </h3>
                            <div class="author-items">
                                <div class="author-image">
                                    <div class="author-img bg-cover"
                                        style="background-image: url('assets/img/news/post-1.png');"></div>
                                    <div class="content">
                                        <h6>Admin</h6>
                                        <p>Co, Founder</p>
                                    </div>
                                </div>
                                <a href="news-details.html" class="link-btn">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".5s">
                    <div class="news-card-items">
                        <div class="news-image">
                            <img src="{{ asset('assets/img/news/02.jpg') }}" alt="news-img">
                        </div>
                        <div class="news-content">
                            <div class="post-list">
                                <span>Uncategorized</span>
                                <p>MARCH 22, 2024</p>
                            </div>
                            <h3>
                                <a href="news-details.html">Best and fastest data
                                    server ever</a>
                            </h3>
                            <div class="author-items">
                                <div class="author-image">
                                    <div class="author-img bg-cover"
                                        style="background-image: url('assets/img/news/post-2.png');"></div>
                                    <div class="content">
                                        <h6>Admin</h6>
                                        <p>Co, Founder</p>
                                    </div>
                                </div>
                                <a href="news-details.html" class="link-btn">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".7s">
                    <div class="news-card-items">
                        <div class="news-image">
                            <img src="{{ asset('assets/img/news/03.jpg') }}" alt="news-img">
                        </div>
                        <div class="news-content">
                            <div class="post-list">
                                <span>Reseller Hosting</span>
                                <p>MARCH 14, 2024</p>
                            </div>
                            <h3>
                                <a href="news-details.html">Life won’t one beast air over above all</a>
                            </h3>
                            <div class="author-items">
                                <div class="author-image">
                                    <div class="author-img bg-cover"
                                        style="background-image: url('assets/img/news/post-3.png');"></div>
                                    <div class="content">
                                        <h6>Admin</h6>
                                        <p>Co, Founder</p>
                                    </div>
                                </div>
                                <a href="news-details.html" class="link-btn">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Brand Section Start -->
    <div class="brand-section fix section-padding section-bg pt-0">
        <div class="container">
            <h3 class="brand-head-title"><img src="{{ asset('assets/img/w.png') }}" alt="img">Recommended By
                <span>WordPress.org</span>
            </h3>
            <div class="swiper brand-slider-2">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="brand-img center">
                            <img src="{{ asset('assets/img/brand/trustipilot.png') }}" alt="img">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-img center">
                            <img src="{{ asset('assets/img/brand/google.png') }}" alt="img">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-img center">
                            <img src="{{ asset('assets/img/brand/wpbeginner.png') }}" alt="img">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-img center">
                            <img src="{{ asset('assets/img/brand/hostadvice.png') }}" alt="img">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-img center">
                            <img src="{{ asset('assets/img/brand/capterra.png') }}" alt="img">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--<< Footer Section Start >>-->
    <footer class="footer-section fix bg-cover" style="background-image: url('assets/img/section-bg.jpg');">
        <div class="footer-widgets-wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                        <div class="single-footer-widget">
                            <div class="widget-head">
                                <a href="index.html">
                                    <img src="{{ asset('assets/img/logo/white-logo.svg') }}" alt="logo-img">
                                </a>
                            </div>
                            <div class="footer-content">
                                <p>
                                    Nullam interdum libero vitae pretium aliquam donec nibh purus laoreet in ullamcorper
                                    vel malesuada.
                                </p>
                                <ul class="contact-info">
                                    <li>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 20 20" fill="none">
                                            <g clip-path="url(#clip0_4461_529)">
                                                <path
                                                    d="M18.7719 14.1213C18.7388 14.0938 14.9913 11.4275 13.9794 11.5906C13.4913 11.6769 13.2125 12.01 12.6531 12.6762C12.4985 12.8617 12.3403 13.0443 12.1788 13.2238C11.8252 13.1086 11.4804 12.9682 11.1469 12.8038C9.42533 11.9656 8.03437 10.5747 7.19625 8.85312C7.03179 8.51964 6.89143 8.1748 6.77625 7.82125C6.96 7.65312 7.2175 7.43625 7.3275 7.34375C7.99062 6.7875 8.32312 6.50812 8.40938 6.01937C8.58625 5.0075 5.90625 1.26125 5.87875 1.2275C5.7567 1.05441 5.59775 0.910578 5.41336 0.806386C5.22897 0.702193 5.02374 0.640241 4.8125 0.625C3.72625 0.625 0.625 4.6475 0.625 5.32562C0.625 5.365 0.681875 9.3675 5.6175 14.3881C10.6325 19.3181 14.635 19.375 14.6744 19.375C15.3519 19.375 19.375 16.2737 19.375 15.1875C19.3596 14.9762 19.2975 14.771 19.1932 14.5866C19.0889 14.4022 18.945 14.2433 18.7719 14.1213ZM14.605 18.1213C14.0625 18.075 10.7 17.6319 6.5 13.5063C2.35437 9.28563 1.9225 5.9175 1.87937 5.39563C2.69861 4.10978 3.68799 2.94064 4.82062 1.92C4.84562 1.945 4.87875 1.9825 4.92125 2.03125C5.78989 3.21702 6.53817 4.48642 7.155 5.82062C6.95441 6.02242 6.7424 6.21253 6.52 6.39C6.17512 6.65278 5.85843 6.95063 5.575 7.27875C5.52704 7.34604 5.4929 7.42217 5.47456 7.50274C5.45621 7.5833 5.45403 7.66671 5.46812 7.74813C5.60039 8.32108 5.80297 8.87549 6.07125 9.39875C7.03243 11.3725 8.62735 12.9672 10.6012 13.9281C11.1244 14.1968 11.6788 14.3996 12.2519 14.5319C12.3333 14.5463 12.4168 14.5443 12.4974 14.5259C12.578 14.5075 12.6541 14.4732 12.7213 14.425C13.0505 14.1404 13.3494 13.8225 13.6131 13.4762C13.8094 13.2425 14.0712 12.9306 14.1706 12.8425C15.5082 13.4587 16.7805 14.2079 17.9681 15.0787C18.02 15.1225 18.0569 15.1562 18.0812 15.1781C17.0606 16.3111 15.8912 17.3007 14.605 18.12V18.1213ZM14.375 9.375H15.625C15.6235 8.04937 15.0962 6.77847 14.1589 5.84111C13.2215 4.90375 11.9506 4.37649 10.625 4.375V5.625C11.6193 5.62599 12.5725 6.0214 13.2756 6.72445C13.9786 7.42749 14.374 8.38074 14.375 9.375Z"
                                                    fill="white" />
                                                <path
                                                    d="M17.5 9.375H18.75C18.7475 7.22088 17.8907 5.15569 16.3675 3.6325C14.8443 2.1093 12.7791 1.25248 10.625 1.25V2.5C12.4477 2.50215 14.1951 3.22717 15.484 4.51602C16.7728 5.80486 17.4978 7.5523 17.5 9.375Z"
                                                    fill="white" />
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_4461_529">
                                                    <rect width="20" height="20" fill="white" />
                                                </clipPath>
                                            </defs>
                                        </svg>
                                        <a href="tel:+61086660112">+6108-666-0112</a>
                                    </li>
                                    <li>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 20 20" fill="none">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M18.0812 13.1941C18.0812 14.883 16.7074 16.2547 15.0206 16.2547H4.97935C3.2926 16.2547 1.91873 14.883 1.91873 13.1941V6.805C1.91835 6.26068 2.06418 5.72624 2.34096 5.25754L7.24049 10.1571C7.9735 10.8922 8.9551 11.2973 10.001 11.2973C11.0448 11.2973 12.0264 10.8922 12.7594 10.1571L17.659 5.25754C17.9358 5.72623 18.0816 6.26067 18.0812 6.805V13.1941H18.0812ZM15.0206 3.74441H4.97935C4.28279 3.74441 3.63978 3.98016 3.12541 4.37238L8.07424 9.32336C8.5865 9.83344 9.27017 10.1164 10.001 10.1164C10.7297 10.1164 11.4135 9.83344 11.9257 9.32336L16.8745 4.37238C16.3602 3.98016 15.7172 3.74441 15.0206 3.74441ZM15.0206 2.56348H4.97935C2.64103 2.56348 0.737793 4.46672 0.737793 6.80504V13.1942C0.737793 15.5346 2.64103 17.4357 4.97935 17.4357H15.0206C17.3589 17.4357 19.2622 15.5346 19.2622 13.1942V6.805C19.2622 4.46668 17.3589 2.56348 15.0206 2.56348Z"
                                                fill="white" />
                                        </svg>
                                        <a href="mailto:info@example.com">info@example.com</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-2 col-lg-4 col-md-3 ps-lg-3 wow fadeInUp" data-wow-delay=".4s">
                        <div class="single-footer-widget">
                            <div class="widget-head">
                                <h3>Company</h3>
                            </div>
                            <ul class="list-area">
                                <li>
                                    <a href="about.html">
                                        <i class="fa-regular fa-chevrons-right"></i>
                                        Hostech About
                                    </a>
                                </li>
                                <li>
                                    <a href="contact.html">
                                        <i class="fa-regular fa-chevrons-right"></i>
                                        Contact Us
                                    </a>
                                </li>
                                <li>
                                    <a href="pricing.html">
                                        <i class="fa-regular fa-chevrons-right"></i>
                                        Pricing Plans
                                    </a>
                                </li>
                                <li>
                                    <a href="faq.html">
                                        <i class="fa-regular fa-chevrons-right"></i>
                                        FAQ’S
                                    </a>
                                </li>
                                <li>
                                    <a href="contact.html">
                                        <i class="fa-regular fa-chevrons-right"></i>
                                        Privacy Policy
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-2 col-lg-4 col-md-3 ps-lg-4 wow fadeInUp" data-wow-delay=".6s">
                        <div class="single-footer-widget style-margin">
                            <div class="widget-head">
                                <h3>Hosting</h3>
                            </div>
                            <ul class="list-area">
                                <li>
                                    <a href="shared-hosting.html">
                                        <i class="fa-regular fa-chevrons-right"></i>
                                        Shared Hosting
                                    </a>
                                </li>
                                <li>
                                    <a href="reseller-hosting.html">
                                        <i class="fa-regular fa-chevrons-right"></i>
                                        Reseller Hosting
                                    </a>
                                </li>
                                <li>
                                    <a href="vps-hosting.html">
                                        <i class="fa-regular fa-chevrons-right"></i>
                                        VPS Hosting
                                    </a>
                                </li>
                                <li>
                                    <a href="cloud-hosting.html">
                                        <i class="fa-regular fa-chevrons-right"></i>
                                        Cloud Hosting
                                    </a>
                                </li>
                                <li>
                                    <a href="dedicated-hosting.html">
                                        <i class="fa-regular fa-chevrons-right"></i>
                                        Dedicated Hosting
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-2 col-lg-4 col-md-6 ps-lg-4 wow fadeInUp" data-wow-delay=".8s">
                        <div class="single-footer-widget">
                            <div class="widget-head">
                                <h3>Support</h3>
                            </div>
                            <ul class="list-area">
                                <li>
                                    <a href="login.html">
                                        <i class="fa-regular fa-chevrons-right"></i>
                                        Login Account
                                    </a>
                                </li>
                                <li>
                                    <a href="register.html">
                                        <i class="fa-regular fa-chevrons-right"></i>
                                        Register Account
                                    </a>
                                </li>
                                <li>
                                    <a href="contact.html">
                                        <i class="fa-regular fa-chevrons-right"></i>
                                        Submit Ticket
                                    </a>
                                </li>
                                <li>
                                    <a href="support.html">
                                        <i class="fa-regular fa-chevrons-right"></i>
                                        Support Center
                                    </a>
                                </li>
                                <li>
                                    <a href="contact.html">
                                        <i class="fa-regular fa-chevrons-right"></i>
                                        Live Chat
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 ps-lg-4 wow fadeInUp" data-wow-delay=".9s">
                        <div class="single-footer-widget">
                            <div class="widget-head">
                                <h3>Newsletter</h3>
                            </div>
                            <div class="footer-content">
                                <p>
                                    Sign up to seargin weekly newsletter to get the latest updates.
                                </p>
                                <div class="footer-input">
                                    <input type="email" id="email2" placeholder="Enter Email Address">
                                    <button class="newsletter-btn" type="submit">
                                        <i class="fa-regular fa-paper-plane"></i>
                                    </button>
                                </div>
                                <div class="social-icon d-flex align-items-center">
                                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#"><i class="fab fa-twitter"></i></a>
                                    <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                                    <a href="#"><i class="fa-brands fa-youtube"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <div class="footer-wrapper d-flex align-items-center justify-content-between">
                    <p class="wow fadeInLeft" data-wow-delay=".3s">
                        © All Copyright 2024 by <a href="index.html">Hostech</a>
                    </p>
                    <ul class="brand-logo wow fadeInRight" data-wow-delay=".5s">
                        <li>
                            <img src="{{ asset('assets/img/visa-logo.png') }}" alt="img">
                        </li>
                        <li>
                            <a href="contact.html">
                                <img src="{{ asset('assets/img/mastercard-logo.png') }}" alt="img">
                            </a>
                        </li>
                        <li>
                            <a href="contact.html">
                                <img src="{{ asset('assets/img/payoneer-logo.png') }}" alt="img">
                            </a>
                        </li>
                        <li>
                            <a href="contact.html">
                                <img src="{{ asset('assets/img/affirm-logo.png') }}" alt="img">
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <a href="#" id="scrollUp" class="scroll-icon">
                <i class="far fa-arrow-up"></i>
            </a>
        </div>
    </footer>
    <!--<< All JS Plugins >>-->
    <script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>
    <!--<< Viewport Js >>-->
    <script src="{{ asset('assets/js/viewport.jquery.js') }}"></script>
    <!--<< Bootstrap Js >>-->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <!--<< Nice Select Js >>-->
    <script src="{{ asset('assets/js/jquery.nice-select.min.js') }}"></script>
    <!--<< Waypoints Js >>-->
    <script src="{{ asset('assets/js/jquery.waypoints.js') }}"></script>
    <!--<< Counterup Js >>-->
    <script src="{{ asset('assets/js/jquery.counterup.min.js') }}"></script>
    <!--<< Swiper Slider Js >>-->
    <script src="{{ asset('assets/js/swiper-bundle.min.js') }}"></script>
    <!--<< MeanMenu Js >>-->
    <script src="{{ asset('assets/js/jquery.meanmenu.min.js') }}"></script>
    <!--<< Magnific Popup Js >>-->
    <script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
    <!--<< Wow Animation Js >>-->
    <script src="{{ asset('assets/js/wow.min.js') }}"></script>
    <!--<< Main.js >>-->
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>

</html>