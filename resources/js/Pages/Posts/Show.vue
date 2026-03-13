<template>
    <Head>
        <title>{{ post.meta_title || post.title }}</title>
        <meta name="description" :content="post.meta_description || post.excerpt || post.title" />
        <meta property="og:title" :content="post.meta_title || post.title" />
        <meta property="og:description" :content="post.meta_description || post.excerpt || post.title" />
        <meta property="og:image" v-if="post.image" :content="'/storage/' + post.image" />
    </Head>

    <MainLayout>
        <!-- Breadcrumb Section Start -->
        <div class="breadcrumb-wrapper bg-cover position-relative" style="background: linear-gradient(135deg, #1e3d0d 0%, #152909 100%); padding: 10px 0; overflow: hidden; border-bottom: 2px solid rgba(151, 215, 0, 0.3);">
            <!-- Decorative Elements -->
            <div class="position-absolute" style="top: -50px; left: -50px; width: 180px; height: 180px; background: rgba(151, 215, 0, 0.05); border-radius: 50%; pointer-events: none;"></div>
            <div class="position-absolute" style="bottom: -80px; left: 15%; width: 250px; height: 250px; background: rgba(151, 215, 0, 0.03); border-radius: 50%; pointer-events: none;"></div>
            <div class="position-absolute" style="top: 20%; right: 25%; width: 120px; height: 120px; background: rgba(151, 215, 0, 0.04); border-radius: 50%; pointer-events: none;"></div>
            <div class="container">
                <div class="page-heading d-flex align-items-center justify-content-between">
                    <div class="page-header-left text-start">
                        <h1 class="wow fadeInUp text-white fw-bold mb-3" data-wow-delay=".3s" style="font-size: 32px; line-height: 1.2;">{{ post.title }}</h1>
                        <ul class="breadcrumb-items wow fadeInUp d-flex gap-3 list-unstyled mt-2" data-wow-delay=".5s">
                            <li><Link href="/" class="text-white opacity-70 small">Beranda</Link></li>
                            <li><i class="fas fa-chevron-right text-white opacity-50 small"></i></li>
                            <li><Link href="/news" class="text-white opacity-70 small">Berita</Link></li>
                            <li><i class="fas fa-chevron-right text-white opacity-50 small"></i></li>
                            <li class="text-white fw-bold small">Detail</li>
                        </ul>
                    </div>
                    <div class="breadcrumb-image wow fadeInUp d-none d-md-block" data-wow-delay=".4s">
                        <img src="/assets/img/logo/digitalinity-icon.png" alt="logo-icon" style="max-height: 100px; opacity: 0.15; filter: brightness(0) invert(1);">
                    </div>
                </div>
            </div>
        </div>

        <!-- Blog Detail Section Start -->
        <section class="blog-detail-section section-padding pt-80 pb-80">
            <div class="container">
                <div class="row g-5">
                    <div class="col-lg-8">
                        <div class="blog-post-content">
                            <div class="featured-image mb-4 text-center" v-if="post.image">
                                <img :src="'/storage/' + post.image" :alt="post.title" class="img-fluid rounded shadow-sm" style="max-height: 500px; width: 100%; object-fit: cover;">
                            </div>
                            
                            <div class="post-meta d-flex align-items-center gap-4 mb-4 border-bottom pb-4">
                                <div class="meta-item d-flex align-items-center gap-2">
                                    <i class="fas fa-user text-success"></i>
                                    <span class="fs-14 text-muted">{{ post.user ? post.user.name : 'Admin' }}</span>
                                </div>
                                <div class="meta-item d-flex align-items-center gap-2">
                                    <i class="fas fa-calendar-alt text-success"></i>
                                    <span class="fs-14 text-muted">{{ formatDate(post.published_at) }}</span>
                                </div>
                                <div class="meta-item d-flex align-items-center gap-2">
                                    <i class="fas fa-folder text-success"></i>
                                    <span class="fs-14 text-muted">{{ post.category ? post.category.name : 'Uncategorized' }}</span>
                                </div>
                            </div>

                            <div class="post-content-body fs-16 lh-lg text-dark">
                                <div v-html="formattedContent"></div>
                            </div>
                            
                            <!-- Share Buttons -->
                            <div class="share-post mt-5 border-top pt-4">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                    <h5 class="mb-0 fw-bold">Bagikan Artikel:</h5>
                                    <div class="social-links d-flex gap-2">
                                        <a href="#" class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;"><i class="fab fa-facebook-f"></i></a>
                                        <a href="#" class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;"><i class="fab fa-twitter"></i></a>
                                        <a href="#" class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;"><i class="fab fa-linkedin-in"></i></a>
                                        <a href="#" class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;"><i class="fas fa-link"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4">
                        <div class="sidebar sticky-top" style="top: 100px;">
                            <!-- Sidebar sections could go here (Popular posts, etc.) -->
                            <div class="card border-0 shadow-sm p-4 bg-light">
                                <h5 class="fw-bold mb-3 border-bottom pb-2">Tentang Penulis</h5>
                                <div class="author-info d-flex align-items-center gap-3">
                                    <div class="avatar-img rounded-circle" :style="`width: 60px; height: 60px; background-image: url('${post.user && post.user.avatar ? '/storage/' + post.user.avatar : '/assets/img/news/post-1.png'}'); background-size: cover;` "></div>
                                    <div>
                                        <h6 class="mb-0 fw-bold">{{ post.user ? post.user.name : 'Admin' }}</h6>
                                        <p class="mb-0 text-muted fs-12">Kontributor Digitalinity</p>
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
import MainLayout from '../../Layouts/MainLayout.vue'
import { computed } from 'vue'

const props = defineProps({
    post: Object
})

const formattedContent = computed(() => {
    if (!props.post.content) return '';
    // Basic newline to <br> if no HTML tags found
    if (!/<[a-z][\s\S]*>/i.test(props.post.content)) {
        return props.post.content.replace(/\n/g, '<br>');
    }
    return props.post.content;
})

function formatDate(dateString) {
    if (!dateString) return '-'
    const date = new Date(dateString)
    return date.toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' })
}
</script>

<style>
.post-content-body p {
    margin-bottom: 1.5rem;
}
.fa-user, .fa-calendar-alt, .fa-folder {
    color: #8cc63f !important;
}
</style>
