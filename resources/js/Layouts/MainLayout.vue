<template>
    <div>
        <!-- Offcanvas Area Start -->
        <div class="fix-area">
            <div class="offcanvas__info">
                <div class="offcanvas__wrapper">
                    <div class="offcanvas__content">
                        <div class="offcanvas__top mb-5 d-flex justify-content-between align-items-center">
                            <div class="offcanvas__logo">
                                <Link href="/">
                                    <img src="/admin-assets/images/logo-full.png" alt="logo-img" style="max-height: 40px;">
                                </Link>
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
                        <div class="mobile-menu-wrapper mb-4">
                            <ul class="mobile-nav-list">
                                <li v-for="menu in $page.props.menus" :key="menu.id" class="mobile-nav-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <Link :href="menu.url || '#'" class="mobile-nav-link" @click="closeOffcanvas">{{ menu.title }}</Link>
                                        <button v-if="menu.children && menu.children.length > 0" 
                                            @click="toggleMenu(menu.id)" 
                                            class="mobile-nav-toggle">
                                            <i class="fas" :class="expandedMenus[menu.id] ? 'fa-angle-up' : 'fa-angle-down'"></i>
                                        </button>
                                    </div>
                                    <ul v-if="menu.children && menu.children.length > 0" 
                                        v-show="expandedMenus[menu.id]" 
                                        class="mobile-sub-nav">
                                        <li v-for="child in menu.children" :key="child.id">
                                            <Link :href="child.url || '#'" @click="closeOffcanvas">{{ child.title }}</Link>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                        <div class="offcanvas__contact">
                            <h4>Contact Info</h4>
                            <ul>
                                <li class="d-flex align-items-center" v-if="$page.props.header_settings.address">
                                    <div class="offcanvas__contact-icon">
                                        <i class="fal fa-map-marker-alt"></i>
                                    </div>
                                    <div class="offcanvas__contact-text">
                                        <a target="_blank" href="#">{{ $page.props.header_settings.address }}</a>
                                    </div>
                                </li>
                                <li class="d-flex align-items-center" v-if="$page.props.header_settings.email">
                                    <div class="offcanvas__contact-icon mr-15">
                                        <i class="fal fa-envelope"></i>
                                    </div>
                                    <div class="offcanvas__contact-text">
                                        <a :href="`mailto:${$page.props.header_settings.email}`">{{ $page.props.header_settings.email }}</a>
                                    </div>
                                </li>
                                <li class="d-flex align-items-center" v-if="$page.props.header_settings.working_hours">
                                    <div class="offcanvas__contact-icon mr-15">
                                        <i class="fal fa-clock"></i>
                                    </div>
                                    <div class="offcanvas__contact-text">
                                        <a target="_blank" href="#">{{ $page.props.header_settings.working_hours }}</a>
                                    </div>
                                </li>
                                <li class="d-flex align-items-center" v-if="$page.props.header_settings.phone">
                                    <div class="offcanvas__contact-icon mr-15">
                                        <i class="far fa-phone"></i>
                                    </div>
                                    <div class="offcanvas__contact-text">
                                        <a :href="`tel:${$page.props.header_settings.phone}`">{{ $page.props.header_settings.phone }}</a>
                                    </div>
                                </li>
                            </ul>
                        <div class="header-button mt-4">
                            <Link :href="$page.props.header_settings.quote_link || '#'" class="theme-btn text-center">
                                Get A Quote <i class="fa-solid fa-arrow-right-long"></i>
                            </Link>
                        </div>
                            <div class="social-icon d-flex align-items-center">
                                <a v-if="$page.props.general_settings.facebook_url" :href="$page.props.general_settings.facebook_url" target="_blank"><i class="fab fa-facebook-f"></i></a>
                                <a v-if="$page.props.general_settings.twitter_url" :href="$page.props.general_settings.twitter_url" target="_blank"><i class="fab fa-twitter"></i></a>
                                <a v-if="$page.props.general_settings.youtube_url" :href="$page.props.general_settings.youtube_url" target="_blank"><i class="fab fa-youtube"></i></a>
                                <a v-if="$page.props.general_settings.linkedin_url" :href="$page.props.general_settings.linkedin_url" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                                <a v-if="$page.props.general_settings.instagram_url" :href="$page.props.general_settings.instagram_url" target="_blank"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="offcanvas__overlay"></div>

        <!-- Header Section Start -->
        <header class="header-section-1">
            <div id="header-sticky" class="header-1">
                <div class="container">
                    <div class="mega-menu-wrapper">
                        <div class="header-main">
                            <div class="header-left">
                                <div class="logo">
                                    <Link href="/" class="header-logo">
                                        <img :src="$page.props.general_settings.logo ? '/storage/' + $page.props.general_settings.logo : '/admin-assets/images/logo-full.png'" alt="logo-img" style="max-height: 40px;">
                                    </Link>
                                    <Link href="/" class="header-logo-2">
                                        <img :src="$page.props.general_settings.logo ? '/storage/' + $page.props.general_settings.logo : '/admin-assets/images/logo-full.png'" alt="logo-img" style="max-height: 40px;">
                                    </Link>
                                </div>
                            </div>
                            <div class="header-right d-flex justify-content-end align-items-center">
                                <div class="mean__menu-wrapper">
                                    <div class="main-menu">
                                        <nav id="mobile-menu">
                                            <ul>
                                                <li v-for="menu in $page.props.menus" :key="menu.id" 
                                                    :class="{
                                                        'has-dropdown': menu.children && menu.children.length > 0 && !menu.is_megamenu,
                                                        'has-megamenu': menu.children && menu.children.length > 0 && menu.is_megamenu
                                                    }">
                                                    <Link :href="menu.url || '#'">
                                                        {{ menu.title }}
                                                        <i v-if="menu.children && menu.children.length > 0" class="fas fa-angle-down"></i>
                                                    </Link>
                                                    
                                                    <!-- Standard Dropdown -->
                                                    <ul v-if="menu.children && menu.children.length > 0 && !menu.is_megamenu" class="submenu">
                                                        <li v-for="child in menu.children" :key="child.id">
                                                            <Link :href="child.url || '#'">{{ child.title }}</Link>
                                                        </li>
                                                    </ul>

                                                    <!-- Mega Menu Dropdown -->
                                                    <div v-if="menu.children && menu.children.length > 0 && menu.is_megamenu" class="mega-menu-content">
                                                        <div class="container">
                                                            <div class="row">
                                                                <div :class="menu.megamenu_image ? 'col-lg-8' : 'col-lg-12'">
                                                                    <div class="mega-menu-items-grid">
                                                                         <div v-for="child in menu.children" :key="child.id" class="mega-item">
                                                                            <a :href="child.url || '#'" class="mega-item-link" style="display:flex !important; flex-direction:row !important; align-items:flex-start !important; gap:16px; padding:15px; border-radius:12px; text-decoration:none; transition: background 0.2s;">
                                                                                <div class="mega-item-icon" v-if="child.icon" style="flex-shrink:0; width:60px; height:60px; background:rgba(118,192,30,0.15); border:1.5px solid rgba(118,192,30,0.2); border-radius:14px; display:flex; align-items:center; justify-content:center; overflow:hidden; padding:10px;">
                                                                                    <img :src="'/storage/' + child.icon" :alt="child.title" style="max-width:100%; max-height:100%; object-fit:contain;">
                                                                                </div>
                                                                                <div class="mega-item-text" style="flex:1; display:flex; flex-direction:column;">
                                                                                    <span class="mega-item-title" style="display:block; font-weight:700; color:#0b1126; font-size:17px; margin-bottom:4px; line-height:1.2;">{{ child.title }}</span>
                                                                                    <p class="mega-item-desc" v-if="child.description" style="font-size:14px; color:#6c757d; margin:0; line-height:1.4;">{{ child.description }}</p>
                                                                                </div>
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-4 d-none d-lg-block" v-if="menu.megamenu_image">
                                                                    <div class="mega-menu-banner">
                                                                        <img :src="'/storage/' + menu.megamenu_image" alt="Promotion" class="img-fluid rounded">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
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
                                    <Link href="/login" class="theme-btn">
                                        Login
                                        <i class="fa-solid fa-arrow-right-long"></i>
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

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

        <!-- Popup Banner Modal -->
        <Teleport to="body">
            <div v-if="showPopup && $page.props.active_popup" class="popup-banner-container" :class="{ 'show': animatePopup }">
                <div class="popup-banner-overlay" @click="closePopup"></div>
                <div class="popup-banner-content">
                    <button class="popup-close-btn" @click="closePopup">
                        <i class="fas fa-times"></i>
                    </button>
                    <div class="popup-image-wrapper">
                        <a :href="$page.props.active_popup.link || 'javascript:void(0)'">
                            <img :src="'/storage/' + $page.props.active_popup.image" :alt="$page.props.active_popup.title || 'Special Offer'" class="popup-image">
                        </a>
                    </div>
                </div>
            </div>
        </Teleport>

        <main>
            <slot />
        </main>

        <!-- Footer Section Start -->
        <footer class="footer-section fix bg-cover" style="background-color: #1e3d0d; padding-bottom: 0 !important; margin-bottom: 0 !important;">
            <div class="footer-widgets-wrapper">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                            <div class="single-footer-widget">
                                <div class="widget-head">
                                    <Link href="/">
                                        <img :src="$page.props.general_settings.logo ? '/storage/' + $page.props.general_settings.logo : '/admin-assets/images/logo-full.png'" alt="logo-img" style="max-height: 40px;">
                                    </Link>
                                </div>
                                <div class="footer-content">
                                    <p>
                                        Nullam dignissim, ante scelerisque the is euismod fermentum odio sem semper the is
                                        erat, a feugiat leo urna eget eros. Duis Aenean a imperdiet risus.
                                    </p>
                                    <div class="social-icon d-flex align-items-center">
                                        <a v-if="$page.props.general_settings.facebook_url" :href="$page.props.general_settings.facebook_url" target="_blank"><i class="fab fa-facebook-f"></i></a>
                                        <a v-if="$page.props.general_settings.twitter_url" :href="$page.props.general_settings.twitter_url" target="_blank"><i class="fab fa-twitter"></i></a>
                                        <a v-if="$page.props.general_settings.youtube_url" :href="$page.props.general_settings.youtube_url" target="_blank"><i class="fab fa-youtube"></i></a>
                                        <a v-if="$page.props.general_settings.linkedin_url" :href="$page.props.general_settings.linkedin_url" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>
                                        <a v-if="$page.props.general_settings.instagram_url" :href="$page.props.general_settings.instagram_url" target="_blank"><i class="fab fa-instagram"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-2 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".4s">
                            <div class="single-footer-widget">
                                <div class="widget-head">
                                    <h3>Hosting</h3>
                                </div>
                                <ul class="list-area">
                                    <li>
                                        <Link href="#">
                                            <i class="fa-solid fa-chevron-right"></i>
                                            Shared Hosting
                                        </Link>
                                    </li>
                                    <li>
                                        <Link href="#">
                                            <i class="fa-solid fa-chevron-right"></i>
                                            Reseller Hosting
                                        </Link>
                                    </li>
                                    <li>
                                        <Link href="#">
                                            <i class="fa-solid fa-chevron-right"></i>
                                            VPS Hosting
                                        </Link>
                                    </li>
                                    <li>
                                        <Link href="#">
                                            <i class="fa-solid fa-chevron-right"></i>
                                            Cloud Hosting
                                        </Link>
                                    </li>
                                    <li>
                                        <Link href="#">
                                            <i class="fa-solid fa-chevron-right"></i>
                                            Dedicated Hosting
                                        </Link>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-xl-2 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".6s">
                            <div class="single-footer-widget">
                                <div class="widget-head">
                                    <h3>Useful Links</h3>
                                </div>
                                <ul class="list-area">
                                    <li>
                                        <Link href="#">
                                            <i class="fa-solid fa-chevron-right"></i>
                                            Hosting Promos
                                        </Link>
                                    </li>
                                    <li>
                                        <Link href="#">
                                            <i class="fa-solid fa-chevron-right"></i>
                                            About Us
                                        </Link>
                                    </li>
                                    <li>
                                        <Link href="#">
                                            <i class="fa-solid fa-chevron-right"></i>
                                            Contact Us
                                        </Link>
                                    </li>
                                    <li>
                                        <Link href="#">
                                            <i class="fa-solid fa-chevron-right"></i>
                                            Our Blog
                                        </Link>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-xl-2 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".8s">
                            <div class="single-footer-widget">
                                <div class="widget-head">
                                    <h3>Support</h3>
                                </div>
                                <ul class="list-area">
                                    <li>
                                        <Link href="#">
                                            <i class="fa-solid fa-chevron-right"></i>
                                            Knowledge Base
                                        </Link>
                                    </li>
                                    <li>
                                        <Link href="#">
                                            <i class="fa-solid fa-chevron-right"></i>
                                            Submit A Ticket
                                        </Link>
                                    </li>
                                    <li>
                                        <Link href="#">
                                            <i class="fa-solid fa-chevron-right"></i>
                                            Video Tutorials
                                        </Link>
                                    </li>
                                    <li>
                                        <Link href="#">
                                            <i class="fa-solid fa-chevron-right"></i>
                                            FAQ's
                                        </Link>
                                    </li>
                                    <li>
                                        <Link href="#">
                                            <i class="fa-solid fa-chevron-right"></i>
                                            Report Abuse
                                        </Link>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".9s">
                            <div class="single-footer-widget">
                                <div class="widget-head">
                                    <h3>Newsletter</h3>
                                </div>
                                <div class="footer-content">
                                    <p>Sign up to receive our latest news & updates.</p>
                                    <div class="footer-input">
                                        <input type="email" id="email2" placeholder="Your Email">
                                        <button class="newsletter-btn" type="submit">
                                            <i class="fa-regular fa-paper-plane"></i>
                                        </button>
                                    </div>
                                    <div class="form-check d-flex align-items-center gap-2 from-customradio">
                                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault12">
                                        <label class="form-check-label" for="flexRadioDefault12" style="color: white;">
                                            I agree to the <a href="#" style="color: white; text-decoration: underline;">Privacy Policy.</a>
                                        </label>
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
                            © All Copyright 2024 by <Link href="/">Hostech</Link>
                        </p>
                        <ul class="footer-menu wow fadeInRight d-flex gap-4" style="list-style: none; margin: 0; padding: 0;" data-wow-delay=".5s">
                            <li>
                                <Link href="#" style="color: white; text-decoration: none;">
                                    Terms & Conditions
                                </Link>
                            </li>
                            <li>
                                <Link href="#" style="color: white; text-decoration: none;">
                                    Privacy Policy
                                </Link>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </footer>
        <!-- Mouse Cursor Start -->
        <div class="mouseCursor cursor-outer"></div>
        <div class="mouseCursor cursor-inner"></div>
    </div>
</template>

<style>
/* Theme Overrides for Digitalinity Branding */
:root {
    --theme-color: #92d050; /* Digitalinity Green */
}
.header-section-1 .header-top {
    background-color: #1e3d0d; /* Dark Green */
}
.hero-section {
    background-color: #0b1126;
}
.hero-1 {
    padding: 130px 0px 140px !important;
}
.hero-1 .hero-image img {
    max-width: 70%;
    height: auto;
}
.doming-name-wrapper {
    margin-top: -100px !important;
}
.hero-1 .hero-content h1 {
    font-size: 52px !important;
    margin-bottom: 15px !important;
}
.hero-1 .hero-content h6 {
    font-size: 16px !important;
}
.theme-btn, .theme-btn.bg-color-2 {
    background-color: var(--theme-color) !important;
    background: var(--theme-color) !important;
    color: #0b1126 !important;
    border-color: var(--theme-color) !important;
}
.theme-btn::before, .theme-btn::after, 
.theme-btn.bg-color-2::before, .theme-btn.bg-color-2::after {
    background-color: #f39c12 !important; /* Orange hover/effect color */
    background: #f39c12 !important;
}
.theme-btn:hover, .theme-btn.bg-color-2:hover {
    background-color: #f39c12 !important; /* Orange hover */
    color: #ffffff !important; /* White text on hover */
    border-color: #f39c12 !important;
}

/* Pricing Section Theme Overrides */
.section-title span.style-border {
    color: var(--theme-color) !important;
}
.section-title span.style-border::before, .section-title span.style-border::after {
    background-color: var(--theme-color) !important;
}
.pricing-tab-header .nav .nav-link.active {
    background-color: var(--theme-color) !important;
}
.save-text {
    color: var(--theme-color) !important;
}

/* Domain Search / Doming Name Wrapper Theme Overrides */
.doming-name-wrapper {
    background-color: #1e3d0d !important; /* Dark Green */
}
.doming-name-wrapper .doming-list li span {
    color: var(--theme-color) !important;
}
.doming-name-wrapper .doming-input button {
    background-color: var(--theme-color) !important;
    color: #0b1126 !important;
    border-color: var(--theme-color) !important;
}
.doming-name-wrapper .doming-input button::before {
    background-color: #f39c12 !important; /* Orange sweep */
}
.doming-name-wrapper .doming-input button:hover::before {
    background-color: #f39c12 !important; /* Orange sweep on hover */
}
.doming-name-wrapper .doming-input button:hover {
    background-color: #f39c12 !important; /* Orange hover */
    color: #0b1126 !important;
    border-color: #f39c12 !important;
}

/* Offcanvas Close Button Overrides */
.offcanvas__close button {
    background-color: var(--theme-color) !important;
    background: var(--theme-color) !important;
    color: #0b1126 !important;
    border: none !important;
    width: 45px !important;
    height: 45px !important;
    line-height: 45px !important;
    border-radius: 50% !important;
    position: relative !important;
    z-index: 1 !important;
    box-shadow: none !important;
}
.offcanvas__close button::before, .offcanvas__close button::after {
    background-color: transparent !important;
    background: transparent !important;
    display: none !important;
}
.offcanvas__close button:hover {
    background-color: #f39c12 !important;
    background: #f39c12 !important;
    color: #ffffff !important;
}

/* Ensure offcanvas button is not black */
.offcanvas__contact .header-button .theme-btn {
    background-color: var(--theme-color) !important;
    background: var(--theme-color) !important;
    color: #0b1126 !important;
}

/* Offcanvas Social Icons */
.offcanvas__info .social-icon a {
    background-color: var(--theme-color) !important;
    color: #0b1126 !important;
}
.offcanvas__info .social-icon a:hover {
    background-color: #f39c12 !important;
    color: #ffffff !important;
}

/* Fix for blue border in offcanvas */
.offcanvas__info {
    border-left: 3px solid var(--theme-color) !important;
}

/* Scroll-up Theme Overrides */
.scroll-up {
    border-color: var(--theme-color) !important;
}
.scroll-up::after {
    color: var(--theme-color) !important;
}
.scroll-up svg path {
    stroke: var(--theme-color) !important;
}

/* Scrollbar Theme Overrides */
::-webkit-scrollbar-track {
    box-shadow: inset 0 0 5px #1e3d0d !important;
}
::-webkit-scrollbar-thumb {
    background-color: #1e3d0d !important;
}

/* Newsletter Button Theme Overrides */
.single-footer-widget .footer-content .footer-input .newsletter-btn {
    background-color: #1e3d0d !important;
    color: var(--theme-color) !important;
}
.single-footer-widget .footer-content .footer-input .newsletter-btn:hover {
    background-color: #1e3d0d !important;
    color: var(--theme-color) !important;
}

/* Search Overlay Theme Overrides */
.search-wrap .search-inner {
    background-color: rgba(11, 17, 38, 0.95); /* Darker background */
}
.search-wrap .main-search-input {
    border-bottom: 2px solid var(--theme-color) !important;
    color: white !important;
}
.search-wrap .main-search-input::placeholder {
    color: rgba(255, 255, 255, 0.5) !important;
}
.search-wrap .search-close {
    color: white !important;
}
.search-wrap .search-close:hover {
    color: #f39c12 !important;
}

/* Footer Links Hover Theme Overrides */
.single-footer-widget .list-area li a:hover {
    color: #f39c12 !important; /* Orange hover */
}
.single-footer-widget .list-area li a:hover i {
    color: #f39c12 !important;
}

/* Fix for white space below footer */
.cursor-inner, .cursor-outer {
    pointer-events: none;
    display: none !important;
}

/* Responsive Menu Hide */
@media (max-width: 1199px) {
    .main-menu, .nav-search, .header-button {
        display: none !important;
    }
    .header-main {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
    }
    .header-left {
        max-width: 70%;
    }
    .header-right {
        display: flex !important;
        gap: 15px !important;
    }
    /* Hide meanmenu default bar that might inject itself at the top */
    .mean-container .mean-bar {
        display: none !important;
    }
}

html.main-layout-active {
    background-color: #0b1126; /* Match footer bottom color to prevent white flashes */
}
html.main-layout-active body {
    overflow-x: hidden;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}
html.main-layout-active main {
    flex-grow: 1;
}
html.main-layout-active .footer-section {
    margin-top: auto;
}
.popup-banner-container {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    visibility: hidden;
    transition: all 0.4s ease;
}

.popup-banner-container.show {
    opacity: 1;
    visibility: visible;
}

.popup-banner-overlay {
    position: absolute;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7);
    backdrop-filter: blur(5px);
}

.popup-banner-content {
    position: relative;
    max-width: 500px;
    width: 90%;
    transform: scale(0.7);
    transition: transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
    z-index: 10;
}

.popup-banner-container.show .popup-banner-content {
    transform: scale(1);
}

.popup-close-btn {
    position: absolute;
    top: -40px;
    right: 0;
    background: white;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    transition: transform 0.3s ease;
}

.popup-close-btn:hover {
    transform: rotate(90deg);
}

.popup-image-wrapper {
    background: white;
    padding: 10px;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.4);
    overflow: hidden;
}

.popup-image {
    width: 100%;
    display: block;
    border-radius: 12px;
}

@media (max-width: 576px) {
    .popup-banner-content {
        max-width: 320px;
    }
    .popup-close-btn {
        top: -15px;
        right: -15px;
    }
}

/* Mega Menu Styles */
.has-megamenu {
    position: static !important;
}

.mega-menu-content {
    position: absolute;
    top: 100%;
    left: 50%;
    transform: translateX(-50%);
    width: 75%;
    background: white;
    box-shadow: 0 15px 50px rgba(0,0,0,0.1);
    padding: 20px 0;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    z-index: 99;
    border-top: 3px solid #76C01E;
    border-radius: 0 0 15px 15px;
}

/* Adjust position for items that might overflow right */
.main-menu ul li:nth-last-child(-n+2) .mega-menu-content {
    left: auto;
    right: 0;
}

.has-megamenu:hover .mega-menu-content {
    opacity: 1;
    visibility: visible;
}

.mega-menu-items-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
}

.mega-item-link {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 12px;
    border-radius: 10px;
    transition: background 0.2s ease;
    text-decoration: none !important;
}

.mega-item-link:hover {
    background: rgba(118, 192, 30, 0.08); /* brand green at 8% */
}

.mega-item-link:hover .mega-item-title {
    color: #76C01E;
}

.mega-item-icon {
    width: 60px;
    height: 60px;
    flex-shrink: 0;
    background: rgba(118, 192, 30, 0.15);
    border: 1.5px solid rgba(118, 192, 30, 0.2);
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 10px;
    overflow: hidden;
    margin-top: 2px; /* slight offset to align with title baseline */
}

.mega-item-icon img {
    max-width: 100%;
    max-height: 100%;
}

.mega-item-title {
    display: block;
    font-weight: 700;
    color: #0b1126;
    font-size: 17px;
    margin-bottom: 4px;
    line-height: 1.2;
}

.mega-item-desc {
    font-size: 14px;
    color: #6c757d;
    margin: 0;
    line-height: 1.4;
}

.mega-item-text {
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
}



.mega-menu-banner {
    height: 100%;
    display: flex;
    align-items: center;
}

.mega-menu-banner img {
    width: 100%;
    max-height: 200px; /* Limited image height */
    object-fit: cover;
    border-radius: 12px;
}

/* Mobile Nav Styles */
.mobile-nav-list {
    list-style: none;
    padding: 0;
    margin: 0;
}
.mobile-nav-item {
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    padding: 12px 0;
}
.mobile-nav-link {
    color: #0b1126 !important;
    font-size: 18px;
    font-weight: 600;
}
.mobile-nav-toggle {
    color: #8cc63f;
    font-size: 20px;
    padding: 5px 10px;
}
.mobile-sub-nav {
    list-style: none;
    padding-left: 20px;
    margin-top: 10px;
}
.mobile-sub-nav li {
    padding: 8px 0;
}
.mobile-sub-nav li a {
    color: #445375 !important;
    font-size: 16px;
}
</style>

<script setup>
import { Link, usePage } from '@inertiajs/vue3'
import { onMounted, onUnmounted, ref } from 'vue'

const { props } = usePage()
const showPopup = ref(false)
const animatePopup = ref(false)

onMounted(() => {
    document.documentElement.classList.add('main-layout-active')

    // Popup logic
    if (props.active_popup) {
        const popup = props.active_popup
        let shouldShow = false

        if (popup.display_frequency === 'always') {
            shouldShow = true
        } else if (popup.display_frequency === 'once_per_session') {
            const sessionShown = sessionStorage.getItem(`popup_session_shown_${popup.id}`)
            if (!sessionShown) shouldShow = true
        } else if (popup.display_frequency === 'timed') {
            const lastShown = localStorage.getItem(`popup_timed_shown_${popup.id}`)
            const intervalMs = (popup.display_interval_minutes || 10) * 60 * 1000
            if (!lastShown || (Date.now() - parseInt(lastShown)) > intervalMs) {
                shouldShow = true
            }
        } else {
            // Default to legacy behavior (once per session) if not set
            const legacyClosed = sessionStorage.getItem('popup_closed_at')
            if (!legacyClosed) shouldShow = true
        }

        if (shouldShow) {
            setTimeout(() => {
                showPopup.value = true
                setTimeout(() => {
                    animatePopup.value = true
                    // Record that it was shown
                    if (popup.display_frequency === 'once_per_session') {
                        sessionStorage.setItem(`popup_session_shown_${popup.id}`, 'true')
                    } else if (popup.display_frequency === 'timed') {
                        localStorage.setItem(`popup_timed_shown_${popup.id}`, Date.now().toString())
                    }
                }, 100)
            }, 1500) // Delay for better UX
        }
    }
})

onUnmounted(() => {
    document.documentElement.classList.remove('main-layout-active')
})

const closePopup = () => {
    animatePopup.value = false
    setTimeout(() => {
        showPopup.value = false
    }, 400)
}

const expandedMenus = ref({})
const toggleMenu = (id) => {
    expandedMenus.value[id] = !expandedMenus.value[id]
}

const closeOffcanvas = () => {
    document.querySelector(".offcanvas__info")?.classList.remove("info-open");
    document.querySelector(".offcanvas__overlay")?.classList.remove("overlay-open");
}
</script>
