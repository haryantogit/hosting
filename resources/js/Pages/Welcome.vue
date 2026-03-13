<template>
    <Head title="Web hosting & WHMCS Template" />
    <MainLayout>
        <!-- Hero Section Start -->
        <div class="swiper hero-slider position-relative">
            <div class="swiper-wrapper">
                <template v-if="heroes && heroes.length">
                    <div class="swiper-slide" v-for="hero in heroes" :key="hero.id">
                        <section class="hero-section hero-1 bg-cover fix hero-dark-overlay" :style="`background-image: url('${hero.background_image || '/assets/img/hero/hero-bg-1.jpg'}'); background-color: #0b1126 !important; text-align: left;` ">
                            <div class="circle-shape-left"></div>
                            <div class="circle-shape-right"></div>
                            <div class="dot-left"></div>
                            <div class="dot-right"></div>
                            <div class="hero-social">
                                <span>Follow on</span>
                                <a v-if="$page.props.general_settings.facebook_url" :href="$page.props.general_settings.facebook_url" target="_blank"><i class="fab fa-facebook-f"></i></a>
                                <a v-if="$page.props.general_settings.twitter_url" :href="$page.props.general_settings.twitter_url" target="_blank"><i class="fab fa-twitter"></i></a>
                                <a v-if="$page.props.general_settings.linkedin_url" :href="$page.props.general_settings.linkedin_url" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>
                                <a v-if="$page.props.general_settings.youtube_url" :href="$page.props.general_settings.youtube_url" target="_blank"><i class="fa-brands fa-youtube"></i></a>
                                <a v-if="$page.props.general_settings.instagram_url" :href="$page.props.general_settings.instagram_url" target="_blank"><i class="fab fa-instagram"></i></a>
                            </div>
                            <div class="container">
                                <div class="row g-4 justify-content-between">
                                    <div class="col-lg-6">
                                        <div class="hero-content">
                                            <span class="sub-text wow fadeInUp">
                                                {{ hero.badge_text || 'Everything You Need to Create a Website' }}
                                            </span>
                                            <h1 class="wow fadeInUp" data-wow-delay=".3s">
                                                {{ hero.title || 'Upgrade To Fastest Cloud Hosting Today' }}
                                            </h1>
                                            <h6 class="wow fadeInUp" data-wow-delay=".5s" v-html="hero.subtitle || 'Unlimited storage, unmetered bandwidth, unbeatable hosting. <br> This gator\'s got ya covered.'"></h6>
                                            <div class="hero-author">
                                                <a :href="hero.button_link || '#'" class="theme-btn bg-color-2 wow fadeInUp" data-wow-delay=".7s">
                                                    {{ hero.button_text || 'Start Free' }} <i class="fas fa-long-arrow-alt-right"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-5 wow fadeInUp" data-wow-delay=".4s">
                                        <div class="hero-image">
                                            <img v-if="hero.illustration_image" :src="hero.illustration_image" alt="illustration">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </template>
                <template v-else>
                    <div class="swiper-slide">
                        <section class="hero-section hero-1 bg-cover fix" style="background-image: url('/assets/img/hero/hero-bg-1.jpg'); background-color: transparent !important;">
                            <div class="container">
                                <div class="row g-4 justify-content-between">
                                    <div class="col-lg-6">
                                        <div class="hero-content">
                                            <h1 class="wow fadeInUp" data-wow-delay=".3s">Setup Hero via Admin</h1>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </template>
            </div>
            <!-- Swiper Navigation -->
            <div class="hero-button-next" style="position: absolute; right: 20px; top: 50%; z-index: 10; cursor: pointer; color: white; display:flex; align-items:center; justify-content:center; width: 40px; height: 40px; border-radius: 50%; background: rgba(0,0,0,0.2);">
                <i class="fa fa-chevron-right"></i>
            </div>
            <div class="hero-button-prev" style="position: absolute; left: 20px; top: 50%; z-index: 10; cursor: pointer; color: white; display:flex; align-items:center; justify-content:center; width: 40px; height: 40px; border-radius: 50%; background: rgba(0,0,0,0.2);">
                <i class="fa fa-chevron-left"></i>
            </div>
            <div class="swiper-pagination hero-pagination"></div>
        </div>
        
        <!-- Domain Name Section Start -->
        <section class="doming-name-area section-padding pt-0 pb-0">
            <div class="container">
                <div class="doming-name-wrapper" style="overflow: hidden; position: relative;">
                    <div class="decorative-blob blob-dom-1"></div>
                    <div class="decorative-blob blob-dom-2"></div>
                    <h3 class="text-white wow fadeInUp" data-wow-delay=".3s" style="position: relative; z-index: 3;">Find Your Perfect Domain Name</h3>
                    <form action="#" class="doming-input-form wow fadeInUp" data-wow-delay=".5s" @submit.prevent style="position: relative; z-index: 3;">
                        <div class="doming-input">
                            <input type="text" placeholder="domain.com">
                            <button class="theme-btn bg-color-2" type="submit">Search Now</button>
                            <div class="select-area">
                                <select name="cate" class="category">
                                    <option value="1">.com</option>
                                    <option value="1">.net</option>
                                    <option value="1">.info</option>
                                    <option value="1">.store</option>
                                </select>
                            </div>
                        </div>
                    </form>
                    <ul class="doming-list" style="position: relative; z-index: 3;">
                        <li class="wow fadeInUp" data-wow-delay=".2s"><span>.com</span>$9.95</li>
                        <li class="wow fadeInUp" data-wow-delay=".4s"><span>.Info</span>$11.99</li>
                        <li class="wow fadeInUp" data-wow-delay=".6s"><span>.Net</span>$8.95</li>
                        <li class="wow fadeInUp" data-wow-delay=".8s"><span>.Store</span>$10.50</li>
                        <li class="wow fadeInUp" data-wow-delay=".9s"><span>.ORG</span>$11.95</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Hosting Section Start -->
        <section class="hosting-section fix section-padding pt-30 pb-100" style="background-color: #fbfdff;">
            <div class="container">
                <div class="section-title-area d-flex justify-content-between align-items-end mb-5">
                    <div class="section-title mb-0">
                        <span class="wow fadeInUp" style="color: #8cc63f; font-weight: 600; display: flex; align-items: center; gap: 10px;">
                            Best Hosting <div style="width: 30px; height: 2px; background: #8cc63f;"></div>
                        </span>
                        <h2 class="wow fadeInUp fw-bold" data-wow-delay=".3s" style="font-size: 42px; color: #0b1126; line-height: 1.2;">
                            Discover Most Powerful Web <br> Hosting Features
                        </h2>
                    </div>
                    <a href="/member/products" class="theme-btn wow fadeInUp d-none d-md-flex" data-wow-delay=".5s" style="background: #8cc63f; color: white; border-radius: 30px; padding: 12px 30px; font-weight: 600;">
                        Explore More <i class="fas fa-long-arrow-alt-right ms-2"></i>
                    </a>
                </div>
                <div class="row g-4">
                    <div v-for="feature in features.filter(f => f.section === 'posisi_1' || !f.section)" :key="feature.id" class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".3s">
                        <div class="hosting-inner-items responsive-style" style="background-image: url('/assets/img/hosting/card-bg.png'); height: 100%;">
                            <div class="icon" style="display: flex; align-items: center; justify-content: center; width: 70px; height: 70px;">
                                <img v-if="feature.icon" :src="'/storage/' + feature.icon" alt="img" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                <img v-else src="/assets/img/hosting/icon-1.png" alt="img" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                            </div>
                            <div class="content">
                                <h3><Link :href="feature.link || '#'" class="feature-link">{{ feature.title }}</Link></h3>
                                <p>{{ feature.description }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Pricing Section Start -->
        <section class="pricing-section fix section-padding section-bg">
            <div class="container">
                <div class="section-title text-center">
                    <span class="style-border wow fadeInUp">Pricing Plans</span>
                    <h2 class="wow fadeInUp" data-wow-delay=".3s">Get the More Powerful With Hostech <br> Website Hosting Plans</h2>
                </div>
                <div class="pricing-tab-header">
                    <div class="arrow-shape">
                    </div>
                    <ul class="nav" role="tablist">
                        <li class="nav-item wow fadeInUp" data-wow-delay=".3s" role="presentation">
                            <a href="#monthly" data-bs-toggle="tab" class="nav-link active" aria-selected="true" role="tab">Monthly</a>
                        </li>
                        <li class="nav-item wow fadeInUp" data-wow-delay=".5s" role="presentation">
                            <a href="#yearly" data-bs-toggle="tab" class="nav-link" aria-selected="false" role="tab" tabindex="-1">Yearly</a>
                        </li>
                    </ul>

                </div>
                <div class="tab-content">
                    <div id="monthly" class="tab-pane fade show active" role="tabpanel">
                        <div class="row g-4">
                            <div v-for="product in products" :key="product.id" class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp">
                                <div class="pricing-card-items responsive-pricing-style" :class="{ active: product.is_popular }">
                                    <div class="popular-badge-banner" v-if="product.is_popular">
                                        TERPOPULER
                                    </div>
                                    <div class="pricing-header-hostinger mb-3 position-relative">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <div>
                                                <h3 class="fw-bold mb-1" style="font-size: 22px; color: #0b1126;">{{ product.name }}</h3>
                                                <p class="text-muted small mb-0" style="line-height: 1.25;">{{ product.description }}</p>
                                            </div>
                                            <span v-if="product.discount_badge" class="badge rounded-pill" style="background-color: #e5ff50; color: #000; font-size: 11px; padding: 4px 10px;">{{ product.discount_badge }}</span>
                                        </div>
                                        
                                        <div class="pricing-cost mb-3" style="min-height: 85px;">
                                            <div v-if="product.original_price_monthly" class="text-secondary text-decoration-line-through" style="font-size: 16px; opacity: 0.7;">Rp{{ product.original_price_monthly }}</div>
                                            <div class="d-flex align-items-baseline gap-1">
                                                <h2 class="fw-bold mb-0 lh-1" style="font-size: 38px; color: #0b1126;">Rp{{ product.price_monthly }}</h2>
                                                <span class="text-secondary small" style="font-size: 14px;">/bln</span>
                                            </div>
                                            <div v-if="product.terms_monthly" class="fw-bold mt-1" style="font-size: 14px; color: #673de6;">{{ product.terms_monthly }}</div>
                                        </div>

                                        <div class="pricing-action">
                                            <!-- Promo dynamic badge -->
                                            <div v-if="product.promo_text" class="mb-2 text-center">
                                                <div class="promo-badge-btn" style="background-color: #fff3e0; color: #f39c12; font-size: 13px; border: none; padding: 8px; border-radius: 8px; font-weight: 600; cursor: default;">
                                                    {{ product.promo_text }}
                                                </div>
                                            </div>
                                            <a href="#" class="btn btn-pricing w-100 fw-bold py-2 rounded-3" :class="{ 'btn-pricing-popular': product.is_popular }">
                                                {{ product.button_text || 'Pilih paket' }}
                                            </a>
                                        </div>
                                    </div>
                                    <ul class="pricing-list">
                                        <li v-for="feat in parseFeatures(product.features)" :key="feat.text" class="d-flex align-items-stretch"
                                            :class="{ 'pricing-title-item': feat.is_title }">
                                            <template v-if="feat.is_title">
                                                <span class="fw-bold">{{ feat.text }}</span>
                                            </template>
                                            <template v-else-if="feat.is_two_column">
                                                <div class="row w-100 g-2 m-0 p-0">
                                                    <div v-for="(col, index) in feat.cols" :key="index" class="col-6 d-flex align-items-start" :class="{ 'color-2': !col.is_included }">
                                                        <i v-if="col.icon_class" :class="col.icon_class" class="custom-feature-icon"></i>
                                                        <i v-else class="fa-solid" :class="col.is_included ? 'fa-check' : (col.is_minus ? 'fa-minus' : 'fa-xmark')"></i> 
                                                        <span class="feat-text" v-html="col.text"></span>
                                                        <span v-if="col.badge" class="badge ms-auto custom-badge" :class="'bg-' + col.badge_color">{{ col.badge }}</span>
                                                    </div>
                                                </div>
                                            </template>
                                            <template v-else>
                                                <div class="d-flex align-items-start w-100" :class="{ 'color-2': !feat.is_included }">
                                                    <i v-if="feat.icon_class" :class="feat.icon_class" class="custom-feature-icon"></i>
                                                    <i v-else class="fa-solid" :class="feat.is_included ? 'fa-check' : (feat.is_minus ? 'fa-minus' : 'fa-xmark')"></i> 
                                                    <span class="feat-text" v-html="feat.text"></span>
                                                    <span v-if="feat.badge" class="badge ms-auto custom-badge" :class="'bg-' + feat.badge_color">{{ feat.badge }}</span>
                                                </div>
                                            </template>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="yearly" class="tab-pane fade" role="tabpanel">
                        <div class="row g-4">
                            <div v-for="product in products" :key="`y-${product.id}`" class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp">
                                <div class="pricing-card-items responsive-pricing-style" :class="{ active: product.is_popular }">
                                    <div class="popular-badge-banner" v-if="product.is_popular">
                                        TERPOPULER
                                    </div>
                                    <div class="pricing-header-hostinger mb-3 position-relative">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <div>
                                                <h3 class="fw-bold mb-1" style="font-size: 22px; color: #0b1126;">{{ product.name }}</h3>
                                                <p class="text-muted small mb-0" style="line-height: 1.25;">{{ product.description }}</p>
                                            </div>
                                            <span v-if="product.discount_badge" class="badge rounded-pill" style="background-color: #e5ff50; color: #000; font-size: 11px; padding: 4px 10px;">{{ product.discount_badge }}</span>
                                        </div>
                                        
                                        <div class="pricing-cost mb-3" style="min-height: 85px;">
                                            <div v-if="product.original_price_yearly" class="text-secondary text-decoration-line-through" style="font-size: 16px; opacity: 0.7;">Rp{{ product.original_price_yearly }}</div>
                                            <div class="d-flex align-items-baseline gap-1">
                                                <h2 class="fw-bold mb-0 lh-1" style="font-size: 38px; color: #0b1126;">Rp{{ product.price_yearly }}</h2>
                                                <span class="text-secondary small" style="font-size: 14px;">/thn</span>
                                            </div>
                                            <div v-if="product.terms_yearly" class="fw-bold mt-1" style="font-size: 14px; color: #673de6;">{{ product.terms_yearly }}</div>
                                        </div>

                                        <div class="pricing-action">
                                            <!-- Promo dynamic badge -->
                                            <div v-if="product.promo_text" class="mb-2 text-center">
                                                <div class="promo-badge-btn" style="background-color: #fff3e0; color: #f39c12; font-size: 13px; border: none; padding: 8px; border-radius: 8px; font-weight: 600; cursor: default;">
                                                    {{ product.promo_text }}
                                                </div>
                                            </div>
                                            <a href="#" class="btn btn-pricing w-100 fw-bold py-2 rounded-3" :class="{ 'btn-pricing-popular': product.is_popular }">
                                                {{ product.button_text || 'Pilih paket' }}
                                            </a>
                                        </div>
                                    </div>
                                    <ul class="pricing-list">
                                        <li v-for="feat in parseFeatures(product.features)" :key="feat.text" class="d-flex align-items-stretch"
                                            :class="{ 'pricing-title-item': feat.is_title }">
                                            <template v-if="feat.is_title">
                                                <span class="fw-bold">{{ feat.text }}</span>
                                            </template>
                                            <template v-else-if="feat.is_two_column">
                                                <div class="row w-100 g-2 m-0 p-0">
                                                    <div v-for="(col, index) in feat.cols" :key="index" class="col-6 d-flex align-items-start" :class="{ 'color-2': !col.is_included }">
                                                        <i v-if="col.icon_class" :class="col.icon_class" class="custom-feature-icon"></i>
                                                        <i v-else class="fa-solid" :class="col.is_included ? 'fa-check' : (col.is_minus ? 'fa-minus' : 'fa-xmark')"></i> 
                                                        <span class="feat-text" v-html="col.text"></span>
                                                        <span v-if="col.badge" class="badge ms-auto custom-badge" :class="'bg-' + col.badge_color">{{ col.badge }}</span>
                                                    </div>
                                                </div>
                                            </template>
                                            <template v-else>
                                                <div class="d-flex align-items-start w-100" :class="{ 'color-2': !feat.is_included }">
                                                    <i v-if="feat.icon_class" :class="feat.icon_class" class="custom-feature-icon"></i>
                                                    <i v-else class="fa-solid" :class="feat.is_included ? 'fa-check' : (feat.is_minus ? 'fa-minus' : 'fa-xmark')"></i> 
                                                    <span class="feat-text" v-html="feat.text"></span>
                                                    <span v-if="feat.badge" class="badge ms-auto custom-badge" :class="'bg-' + feat.badge_color">{{ feat.badge }}</span>
                                                </div>
                                            </template>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Support Section Start -->
        <section class="theme-dark-section support-section">
            <div class="decorative-blob blob-1"></div>
            <div class="decorative-blob blob-2"></div>
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-7">
                        <div class="support-content text-start">
                            <span class="section-tag wow fadeInUp">Contact Us</span>
                            <h2 class="text-white wow fadeInUp fw-bold mt-3 mb-4" data-wow-delay=".3s" style="font-size: 48px; line-height: 1.1;">
                                24/7 Customer Support Here To Assist <br class="d-none d-xl-block"> You Every Step Of The Way
                            </h2>
                            <a :href="`https://wa.me/${$page.props.general_settings.phone || ''}`" target="_blank" class="whatsapp-btn wow fadeInUp" data-wow-delay=".5s">
                                WhatsApp Now <i class="fas fa-long-arrow-alt-right"></i>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="support-illustration-wrapper wow fadeInRight" data-wow-delay=".4s">
                            <img src="/assets/img/support/support-illustration.png" alt="Support Illustration">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Fast & Easy Hosting Section (2-Column) -->
        <section class="hosting-section fix section-padding pt-100 pb-100" style="background-color: #fbfdff;">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <div class="section-title mb-4">
                            <span class="wow fadeInUp" style="color: #8cc63f !important; font-weight: 700; display: flex; align-items: center; gap: 10px;">
                                Best Hosting <div style="width: 30px; height: 3px; background: #8cc63f !important;"></div>
                            </span>
                            <h2 class="wow fadeInUp fw-bold" data-wow-delay=".3s" style="font-size: 42px; color: #0b1126; line-height: 1.2;">
                                Get Started Fast & Easily <br> With Best Hosting
                            </h2>
                        </div>
                        
                        <div class="feature-vertical-list">
                            <div v-for="feature in features.filter(f => f.section === 'posisi_2')" :key="feature.id" class="feature-item-v wow fadeInUp" data-wow-delay=".4s">
                                <div class="icon-v">
                                    <img v-if="feature.icon" :src="'/storage/' + feature.icon" alt="img">
                                    <img v-else src="/assets/img/hosting/icon-1.png" alt="img">
                                </div>
                                <div class="content-v" style="flex: 1;">
                                    <h3>{{ feature.title }}</h3>
                                    <p>{{ feature.description }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 pt-2">
                            <a href="/member/products" class="theme-btn wow fadeInUp" data-wow-delay=".5s" style="background: #8cc63f; color: #0b1126; border: none;">
                                Explore More <i class="fas fa-long-arrow-alt-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="hosting-main-illustration wow fadeInRight" data-wow-delay=".4s">
                            <img src="/assets/img/hosting/hosting-3d-premium.png" alt="Hosting Illustration" class="img-fluid">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Brand Section Start (Now above Testimonials) -->
        <div v-if="brands && brands.length" class="brand-section pt-0 pb-100 bg-white mt-50 mb-150">
            <div class="container">
                <div class="swiper brand-slider pb-60 pt-0">
                    <div class="swiper-wrapper">
                        <div v-for="brand in brands" :key="brand.id" class="swiper-slide">
                            <div class="brand-img center">
                                <img :src="`/storage/${brand.logo_path}`" :alt="brand.name" style="max-height: 50px; opacity: 1; transition: all 0.3s ease;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Testimonials Section Start -->
        <section class="theme-dark-section pt-200 pb-120">
            <div class="decorative-blob blob-3"></div>
            <div class="container">
                <div class="section-title-area d-flex justify-content-between align-items-end mb-0 testimonial-header">
                    <div class="section-title mb-0">
                        <span class="section-tag wow fadeInUp mb-0 testimonial-tag" style="margin-bottom: 0px !important;">Testimonials</span>
                        <h2 class="text-white wow fadeInUp fw-bold mt-0 mb-0 testimonial-title" data-wow-delay=".3s" style="font-size: 42px; margin-top: 5px !important; margin-bottom: 0px !important;">
                            Latest Clients Feedback
                        </h2>
                    </div>
                    <div class="d-flex gap-3 mb-2">
                        <div class="swiper-nav-btn testimonial-prev">
                            <i class="fas fa-chevron-left"></i>
                        </div>
                        <div class="swiper-nav-btn testimonial-next active-nav">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </div>
                </div>
                
                <div class="tesimonial-wrapper">
                    <div class="swiper testimonial-slider">
                        <div class="swiper-wrapper">
                            <div v-for="testi in testimonials" :key="testi.id" class="swiper-slide mb-5">
                                <div class="testimonial-card-items">
                                    <div class="star">
                                        <i v-for="i in 5" :key="i" class="fas fa-star" :style="i <= testi.rating ? '' : 'opacity: 0.3'"></i>
                                    </div>
                                    <div class="icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="44" height="33" viewBox="0 0 44 33" fill="none">
                                            <path d="M16 16.2929L0.5 31.7929V0.5H16V16.2929ZM43.5 16.2929L28 31.7929V0.5H43.5V16.2929Z" stroke="white"/>
                                        </svg>
                                    </div>
                                    <div class="client-image bg-cover" :style="`background-image: url('${testi.avatar ? '/storage/' + testi.avatar : '/assets/img/testimonial/client-1.png'}');` ">
                                        <div class="circle-shape">
                                            <img src="/assets/img/testimonial/circle.png" alt="shape">
                                        </div>
                                    </div>
                                    <p class="text-white">
                                        {{ testi.content }}
                                    </p>
                                    <div class="client-info">
                                        <h4 class="text-white fw-bold mb-1">{{ testi.client_name }}</h4>
                                        <span class="text-white opacity-60">{{ testi.company || 'Customer' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- News Section Start -->
        <section v-if="posts && posts.length" class="news-section fix section-padding section-bg pt-100 pb-100" style="background-color: #f8f9fa;">
            <div class="container">
                <div class="section-title-area mb-5 d-flex align-items-center justify-content-between flex-wrap gap-4">
                    <div class="section-title">
                        <span class="wow fadeInUp" style="color: #8cc63f !important; font-weight: 700; display: flex; align-items: center; gap: 10px;">
                            Our News <div style="width: 30px; height: 3px; background: #8cc63f !important;"></div>
                        </span>
                        <h2 class="wow fadeInUp fw-bold" data-wow-delay=".3s" style="font-size: 42px; color: #0b1126;">Explore Latest News</h2>
                    </div>
                    <Link href="/news" class="theme-btn wow fadeInUp" data-wow-delay=".5s" style="background-color: #8cc63f; color: white; border: none; padding: 12px 30px; border-radius: 50px; font-weight: 700;">
                        See All More <i class="fas fa-long-arrow-alt-right ms-2"></i>
                    </Link>
                </div>
                <div class="row g-4">
                    <div class="swiper news-slider-home">
                        <div class="swiper-wrapper">
                            <div v-for="(post, index) in posts" :key="post.id" class="swiper-slide mb-4">
                                <Link :href="`/news/${post.slug}`" class="news-card-items d-block" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); height: 100%; text-decoration: none; cursor: pointer; transition: all 0.3s ease;">
                                    <div class="news-image" style="height: 240px; overflow: hidden;">
                                        <img :src="post.image ? '/storage/' + post.image : '/assets/img/news/01.jpg'" alt="news-img" style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                    <div class="news-content p-4" style="position: relative; margin-top: -40px; background: white; margin-left: 20px; margin-right: 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                                        <div class="post-list d-flex align-items-center justify-content-between mb-3">
                                            <span class="badge" style="background-color: rgba(140, 198, 63, 0.1); color: #8cc63f; padding: 6px 12px; border-radius: 50px; font-size: 11px; font-weight: 700;">{{ post.category ? post.category.name : 'Uncategorized' }}</span>
                                            <p class="mb-0" style="font-size: 12px; font-weight: 600; color: #6c757d; text-transform: uppercase;">{{ formatDate(post.published_at) }}</p>
                                        </div>
                                        <h3 class="text-dark hover-green" style="font-size: 20px; font-weight: 700; line-height: 1.4; margin-bottom: 25px; transition: color 0.3s ease;">
                                            {{ post.title }}
                                        </h3>
                                        <div class="author-items d-flex align-items-center justify-content-between border-top pt-3">
                                            <div class="author-image d-flex align-items-center gap-3">
                                                <div class="author-img bg-cover"
                                                    :style="`width: 40px; height: 40px; border-radius: 50%; background-image: url('${post.user && post.user.avatar ? '/storage/' + post.user.avatar : '/assets/img/news/post-1.png'}'); background-color: #f1f8e9;` "></div>
                                                <div class="content">
                                                    <h6 class="mb-0 fw-bold text-dark" style="font-size: 14px;">{{ post.user ? post.user.name : 'Admin' }}</h6>
                                                    <p class="mb-0 text-muted" style="font-size: 11px;">Author</p>
                                                </div>
                                            </div>
                                            <div class="link-btn" style="width: 35px; height: 35px; border-radius: 50%; background-color: rgba(140, 198, 63, 0.1); color: #8cc63f; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease;">
                                                <i class="fa-solid fa-arrow-right"></i>
                                            </div>
                                        </div>
                                    </div>
                                </Link>
                            </div>
                        </div>
                        <div class="swiper-pagination news-pagination"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ Section Start -->
        <section v-if="faqs && faqs.length" class="faq-section fix section-padding bg-white pt-100 pb-100">
            <div class="container">
                <div class="faq-wrapper">
                    <div class="row g-4 align-items-center">
                        <div class="col-lg-6 wow fadeInUp" data-wow-delay=".3s">
                            <div class="faq-image">
                                <img src="/assets/img/faq-illustration.png" alt="img" class="img-fluid">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="faq-content">
                                <div class="section-title mb-4">
                                    <span class="wow fadeInUp" style="color: #8cc63f !important; font-weight: 700; display: flex; align-items: center; gap: 10px;">
                                        FAQ’S <div style="width: 30px; height: 3px; background: #8cc63f !important;"></div>
                                    </span>
                                    <h2 class="wow fadeInUp fw-bold" data-wow-delay=".3s" style="font-size: 42px; color: #0b1126; line-height: 1.2;">
                                        Prioritize Your Site’s Safety and Security
                                    </h2>
                                </div>
                                <div class="faq-accordion mt-4 mt-md-0">
                                    <div class="accordion" id="faqAccordion">
                                        <div v-for="(faq, index) in faqs" :key="faq.id" class="accordion-item wow fadeInUp" :data-wow-delay="`.${index+3}s`">
                                            <h5 class="accordion-header">
                                                <button class="accordion-button" :class="{ 'collapsed': index !== 0 }"
                                                    type="button" data-bs-toggle="collapse"
                                                    :data-bs-target="`#faq${index}`"
                                                    :aria-expanded="index === 0 ? 'true' : 'false'"
                                                    :aria-controls="`faq${index}`">
                                                    {{ faq.question }}
                                                </button>
                                            </h5>
                                            <div :id="`faq${index}`"
                                                class="accordion-collapse collapse" :class="{ 'show': index === 0 }"
                                                data-bs-parent="#faqAccordion">
                                                <div class="accordion-body">
                                                    {{ faq.answer }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </MainLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3'
import MainLayout from '../Layouts/MainLayout.vue'
import { onMounted } from 'vue'

defineProps({
    products: Array,
    features: Array,
    testimonials: Array,
    faqs: Array,
    heroes: Array,
    brands: Array,
    posts: Array
})

function formatDate(dateString) {
    if (!dateString) return '-'
    const date = new Date(dateString)
    return date.toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' })
}

onMounted(() => {
    // Wait slightly for DOM to be fully loaded to ensure Swiper can attach
    setTimeout(() => {
        if (typeof Swiper !== 'undefined') {
            // Hero Slider
            new Swiper('.hero-slider', {
                loop: true,
                autoplay: { delay: 5000, disableOnInteraction: false },
                navigation: { nextEl: '.hero-button-next', prevEl: '.hero-button-prev' },
                pagination: { el: '.hero-pagination', clickable: true },
            })

            // Testimonial Slider
            new Swiper('.testimonial-slider', {
                loop: true,
                slidesPerView: 1,
                spaceBetween: 30,
                autoplay: { delay: 4000, disableOnInteraction: false },
                navigation: { nextEl: '.testimonial-next', prevEl: '.testimonial-prev' },
                breakpoints: {
                    768: { slidesPerView: 2 },
                    1200: { slidesPerView: 3 }
                }
            })

            // Brand Slider
            new Swiper('.brand-slider', {
                loop: true,
                slidesPerView: 2,
                spaceBetween: 30,
                autoplay: { delay: 3000, disableOnInteraction: false },
                breakpoints: {
                    576: { slidesPerView: 3 },
                    992: { slidesPerView: 4 },
                    1200: { slidesPerView: 5 }
                }
            })
            // News Slider
            new Swiper('.news-slider-home', {
                loop: false,
                slidesPerView: 1,
                spaceBetween: 30,
                autoplay: { delay: 4000, disableOnInteraction: false },
                pagination: { el: '.news-pagination', clickable: true },
                breakpoints: {
                    768: { slidesPerView: 2 },
                    1200: { slidesPerView: 3 }
                }
            })
        }
    }, 100)
})

function parseFeatures(features) {
    if (!features) return []
    let arr = []
    if (typeof features === 'string') {
        try {
            arr = JSON.parse(features) || []
        } catch(e) {
            arr = []
        }
    } else if (Array.isArray(features)) {
        arr = features
    }
    
    return arr.map(f => {
        let text = String(f).trim();
        let cols = text.split('||').map(c => c.trim());
        let parsedCols = cols.map(colText => {
            let is_included = true;
            let is_title = false;
            let is_minus = false;
            let icon_class = null;
            let badge = null;
            let badge_color = 'primary';
            
            const badgeMatch = colText.match(/(.*?)\s*\[(.*?)\]$/);
            if (badgeMatch) {
                colText = badgeMatch[1].trim();
                badge = badgeMatch[2].trim();
                if (badge.toLowerCase() === 'gratis' || badge.toLowerCase() === 'free') badge_color = 'success';
                else if (badge.toLowerCase() === 'baru' || badge.toLowerCase() === 'new') badge_color = 'primary';
                else badge_color = 'secondary';
            }

            if (colText.startsWith('! ')) {
                is_title = true;
                colText = colText.substring(2).trim();
            } else if (colText.includes(' | ')) {
                let parts = colText.split(' | ');
                icon_class = parts[0].trim();
                colText = parts[1].trim();
            } else if (colText.toLowerCase().startsWith('x ')) {
                is_included = false;
                colText = colText.substring(2).trim();
            } else if (colText.startsWith('~ ')) {
                is_included = false;
                is_minus = true;
                colText = colText.substring(2).trim();
            } else if (colText.startsWith('- ')) {
                is_included = true;
                colText = colText.substring(2).trim();
            }
            return { text: colText, is_included, is_title, is_minus, icon_class, badge, badge_color };
        });
        
        // Return first column properties at root level for backward compatibility,
        // but include all parsed columns in a 'cols' array.
        let result = { ...parsedCols[0], cols: parsedCols };
        if (parsedCols.length > 1) result.is_two_column = true;
        return result;
    })
}
</script>

<style scoped>
.hero-dark-overlay {
    position: relative;
}
.hero-dark-overlay::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.45);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    z-index: 1;
}
/* Memastikan konten di atas overlay tanpa merusak posisi asli */
.hero-dark-overlay .container {
    position: relative;
    z-index: 2;
}
.hero-dark-overlay .hero-social,
.hero-dark-overlay .circle-shape-right,
.hero-dark-overlay .dot-left,
.hero-dark-overlay .dot-right {
    z-index: 2;
}

/* Memastikan gambar dinamis menyesuaikan kotak putih bawaan template */
.pricing-card-items .icon {
    /* Tetap gunakan ukuran aslinya dari template untuk mempertahankan kotak putih */
    display: flex;
    align-items: center;
    justify-content: center;
}
.pricing-card-items .icon img {
    max-width: 45px !important;
    max-height: 45px !important;
    object-fit: contain;
}

/* Custom Features Styling */
.pricing-list li.pricing-title-item {
    padding-left: 0;
    font-weight: 700;
    color: #0b1126;
    padding-top: 15px;
    margin-top: 15px;
    margin-bottom: 10px;
    border-top: 1px dashed #e9ecef;
}
.pricing-list .pricing-title-item i {
    display: none; /* No icon for titles */
}
.pricing-list li i.custom-feature-icon {
    color: #4b5563 !important; /* Dark gray for custom icons */
    font-size: 15px;
}
.pricing-list li i.fa-xmark {
    color: #dc3545 !important; /* Red for cross marks */
}
.pricing-list li i.fa-minus {
    color: #6c757d !important; /* Gray for minus marks */
}
.custom-badge {
    font-size: 11px;
    padding: 3px 8px;
    border-radius: 12px;
    font-weight: 600;
}
.pricing-list li {
    font-size: 13px;
    margin-bottom: 5px;
}
.feat-text {
    flex: 1;
    line-height: 1.4; /* Increased from 1.25 for better readability */
    vertical-align: middle;
}
.pricing-list li.d-flex {
    min-height: 38px; /* Restored from 32px */
    align-items: flex-start !important;
    padding-top: 8px; /* Restored from 5px */
    padding-bottom: 8px;
}
.pricing-list li i {
    margin-top: 3px; /* Slightly adjusted for 8px padding */
    margin-right: 12px;
}

/* Memperbaiki Box Putih Pricing agar mengikuti tinggi fitur = dinamis */
.pricing-card-items {
    background-color: #ffffff;
    border-radius: 20px;
    padding: 35px; /* Increased from 25px for better breathing room */
    height: 100%;
    position: relative;
    border: 2px solid transparent;
    transition: all 0.3s ease-in-out;
}
.pricing-card-items.active {
    border-color: #8cc63f;
    padding-top: 25px; /* Same as regular cards */
    margin-top: 45px; /* Space for the banner above */
    margin-bottom: -45px; /* Compensate so bottom aligns with siblings */
    transform: translateY(-25px);
    box-shadow: 0 15px 40px rgba(140, 198, 63, 0.15);
    border-radius: 20px; /* Fully rounded like regular cards */
    overflow: visible; /* Allow banner to overflow above */
}
.popular-badge-banner {
    background-color: #8cc63f;
    color: #ffffff;
    font-weight: 700;
    text-align: center;
    padding: 14px 30px; /* Taller banner */
    position: absolute;
    top: -40px; /* Sits above the card */
    left: 50%;
    transform: translateX(-50%);
    min-width: 200px;
    border-radius: 30px 30px 0 0; /* Rounded top, flat bottom flush with card */
    font-size: 13px;
    letter-spacing: 1px;
    text-transform: uppercase;
    z-index: 10;
}
.pricing-card-items .pricing-bg {
    display: none !important;
}

/* Pricing Header & Alignment */
.pricing-header-hostinger {
    display: flex;
    flex-direction: column;
    min-height: 250px; /* Reduced from 280px for tighter feel */
    margin-bottom: 1.5rem;
}

.pricing-action {
    margin-top: auto;
}

/* Button Styles & Hover */
.btn-pricing {
    background-color: #ffffff;
    color: #8cc63f;
    border: 1px solid #8cc63f;
    transition: all 0.2s ease-in-out;
    font-size: 15px;
    padding: 10px 0;
}

.btn-pricing:hover {
    background-color: #8cc63f;
    color: #ffffff;
    border-color: #8cc63f;
    box-shadow: 0 4px 12px rgba(140, 198, 63, 0.3);
}

.btn-pricing-popular {
    background-color: #8cc63f;
    color: #ffffff;
    border: 1px solid #8cc63f;
}

.btn-pricing-popular:hover {
    background-color: #f39c12;
    border-color: #f39c12;
    color: #ffffff;
    box-shadow: 0 4px 15px rgba(243, 156, 18, 0.4);
}

.promo-badge-btn {
    pointer-events: none; /* Make label non-interactive */
}

.feature-link {
    color: #8cc63f !important;
    transition: color 0.3s ease;
}

.feature-link:hover {
    color: #f39c12 !important;
}

/* Testimonial & Support Sections Shared Styles */
.theme-dark-section {
    background: linear-gradient(135deg, #0b1805 0%, #050a04 100%); /* Forest Green Black Gradient */
    position: relative;
    overflow: hidden;
}

.testimonial-header {
    margin-bottom: 80px !important;
    margin-top: 60px !important;
}

.testimonial-tag {
    margin-bottom: 20px !important;
    display: inline-block;
}

.testimonial-title {
    margin-top: 15px !important;
    margin-bottom: 0px !important;
}

.decorative-blob {
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    z-index: 1;
    pointer-events: none;
    opacity: 0.15;
}

.blob-1 {
    width: 300px;
    height: 300px;
    background: #8cc63f;
    top: -100px;
    left: -100px;
}

.blob-2 {
    width: 400px;
    height: 400px;
    background: #f39c12;
    bottom: -150px;
    right: -100px;
    opacity: 0.1;
}

.blob-3 {
    width: 250px;
    height: 250px;
    background: #8cc63f;
    top: 50%;
    right: 10%;
    transform: translateY(-50%);
}

.blob-dom-1 {
    width: 250px;
    height: 250px;
    background: #8cc63f;
    top: -80px;
    left: -80px;
    opacity: 0.1;
}

.blob-dom-2 {
    width: 300px;
    height: 300px;
    background: #f39c12;
    bottom: -100px;
    right: -80px;
    opacity: 0.08;
}

.doming-name-wrapper {
    background: linear-gradient(135deg, #132a08 0%, #0a1504 100%) !important;
    border: 1px solid rgba(149, 211, 58, 0.1);
}

.support-section {
    padding-top: 60px;
    padding-bottom: 20px;
    z-index: 2;
}

.theme-dark-section .container {
    position: relative;
    z-index: 3;
}


.testimonial-card-items {
  position: relative;
  padding: 30px 40px 50px;
  z-index: 9;
}

.testimonial-card-items .star {
  color: #f39c12;
  position: absolute;
  right: 40px;
  top: 33%;
}

.testimonial-card-items .icon {
  position: absolute;
  bottom: 40px;
  right: 40px;
}

.testimonial-card-items::before {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  width: 100%;
  height: 100%;
  content: "";
  border-radius: 0px 50px;
  border: 1px solid rgba(255, 255, 255, 0.1);
  background: rgba(255, 255, 255, 0.15);
  top: 80px;
  height: initial;
  z-index: -1;
}

.testimonial-card-items .client-image {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  position: relative;
  background-size: cover;
  background-position: center;
  border: 4px solid rgba(255, 255, 255, 0.2);
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
}

.testimonial-card-items .client-image .circle-shape {
  position: absolute;
  top: 23%;
  left: 50%;
  transform: translate(-50%, -50%);
  z-index: -1;
}

.testimonial-card-items p {
  color: white;
  margin-top: 15px;
  opacity: 0.9;
  line-height: 1.7;
}

.testimonial-card-items .client-info {
  margin-top: 20px;
}

.testimonial-card-items .client-info h4 {
  color: white;
  margin-bottom: 5px;
  font-size: 20px;
}

.testimonial-card-items .client-info span {
  color: white;
  opacity: 0.6;
}


.feature-vertical-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
    margin-top: 20px;
}

.feature-item-v {
    display: flex;
    gap: 20px;
    align-items: center;
    background: #f4f9ff;
    border: 1px solid #e8f0f9;
    border-radius: 12px;
    padding: 20px;
    transition: all 0.3s ease;
}

.feature-item-v:hover {
    transform: translateX(10px);
    background: #ffffff;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
}

.icon-v {
    width: 50px;
    height: 50px;
    flex-shrink: 0;
    background: white;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.03);
}

.icon-v img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

.content-v h3 {
    font-size: 18px;
    color: #0b1126;
    margin-bottom: 2px;
    font-weight: 700;
}

.content-v p {
    font-size: 13px;
    color: #6c757d;
    margin: 0;
    line-height: 1.4;
}

.hosting-main-illustration {
    text-align: center;
}

.hosting-main-illustration img {
    max-width: 100%;
    height: auto;
    border-radius: 20px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.1);
}

.whatsapp-btn {
    background: #f39c12;
    color: white;
    padding: 14px 28px;
    border-radius: 50px;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-weight: 600;
    transition: all 0.3s ease;
    border: none;
    text-decoration: none;
}

.whatsapp-btn:hover {
    background: #e67e22;
    transform: scale(1.05);
    color: white;
}

.support-illustration-wrapper img {
    max-width: 100%;
    max-height: 380px;
    width: auto;
    height: auto;
    filter: drop-shadow(0 20px 40px rgba(0,0,0,0.3));
}

.section-tag {
    color: #ffffff;
    opacity: 0.8;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.section-tag::after {
    content: "";
    width: 30px;
    height: 2px;
    background: #8cc63f;
}


.tesimonial-wrapper {
  margin-right: -31%;
  margin-top: -60px !important;
}
@media (max-width: 1199px) {
  .tesimonial-wrapper {
    margin-right: 0;
  }
}

.swiper-nav-btn {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    cursor: pointer;
    transition: all 0.3s ease;
    background: transparent;
}

.swiper-nav-btn:hover {
    background: rgba(255,255,255,0.1);
}

.swiper-nav-btn.active-nav {
    background: #f39c12;
    border-color: #f39c12;
}

.testimonial-prev {
    border-color: rgba(255,255,255,0.3);
}

.testimonial-next {
    background: #f39c12 !important;
    border-color: #f39c12 !important;
}

/* FAQ Accordion Styles */
.faq-accordion .accordion-item {
    border: none;
    margin-bottom: 15px;
    border-radius: 10px !important;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.03);
}

.faq-accordion .accordion-button {
    padding: 20px 25px;
    font-weight: 600;
    color: #0b1126;
    background-color: #fafff0;
    border: none;
    box-shadow: none;
}

.faq-accordion .accordion-button:not(.collapsed) {
    color: #8cc63f !important;
    background-color: #f1f8e9;
}

.faq-accordion .accordion-button:focus {
    box-shadow: none;
    border-color: rgba(140, 198, 63, 0.1);
}

.faq-accordion .accordion-button::after {
    background-size: 15px;
    filter: sepia(100%) hue-rotate(45deg) saturate(300%); /* Force green tint if SVG isn't coloring */
}

.faq-accordion .accordion-button:not(.collapsed)::after {
    filter: sepia(100%) hue-rotate(45deg) saturate(300%) brightness(0.8);
}

.faq-accordion .accordion-body {
    padding: 0 25px 25px;
    color: #6c757d;
    line-height: 1.6;
    background-color: #f1f8e9;
}

.hover-green:hover {
    color: #8cc63f !important;
}

.link-btn:hover {
    background-color: #8cc63f !important;
    color: white !important;
    transform: translateX(3px);
}
</style>
