<template>
    <Head title="Berita Terbaru" />
    <MainLayout>
        <!-- Breadcrumb Section Start -->
        <div class="breadcrumb-wrapper bg-cover position-relative" style="background: linear-gradient(135deg, #1e3d0d 0%, #152909 100%); padding: 15px 0; overflow: hidden; border-bottom: 2px solid rgba(151, 215, 0, 0.3);">
            <!-- Decorative Elements -->
            <div class="position-absolute" style="top: -50px; left: -50px; width: 200px; height: 200px; background: rgba(151, 215, 0, 0.05); border-radius: 50%; pointer-events: none;"></div>
            <div class="position-absolute" style="bottom: -100px; left: 10%; width: 300px; height: 300px; background: rgba(151, 215, 0, 0.03); border-radius: 50%; pointer-events: none;"></div>
            <div class="position-absolute" style="top: 10%; right: 20%; width: 150px; height: 150px; background: rgba(151, 215, 0, 0.04); border-radius: 50%; pointer-events: none;"></div>
            <div class="container">
                <div class="page-heading d-flex align-items-center justify-content-between">
                    <div class="page-header-left text-start">
                        <h1 class="wow fadeInUp text-white fw-bold display-4" data-wow-delay=".3s">Berita & Artikel</h1>
                        <ul class="breadcrumb-items wow fadeInUp d-flex gap-3 list-unstyled mt-3" data-wow-delay=".5s">
                            <li><Link href="/" class="text-white opacity-70">Beranda</Link></li>
                            <li><i class="fas fa-chevron-right text-white opacity-50 small"></i></li>
                            <li class="text-white fw-bold">Berita</li>
                        </ul>
                    </div>
                    <div class="breadcrumb-image wow fadeInUp d-none d-md-block" data-wow-delay=".4s">
                        <img src="/assets/img/logo/digitalinity-icon.png" alt="logo-icon" style="max-height: 120px; opacity: 0.15; filter: brightness(0) invert(1);">
                    </div>
                </div>
            </div>
        </div>

        <!-- News Section Start -->
        <section class="news-list-section section-padding pt-100 pb-100">
            <div class="container">
                <div class="row g-4">
                    <div v-for="post in posts.data" :key="post.id" class="col-xl-4 col-lg-6 col-md-6">
                        <div class="news-card-items" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); height: 100%; border: 1px solid #eee;">
                            <div class="news-image" style="height: 240px; overflow: hidden;">
                                <img :src="post.image ? '/storage/' + post.image : '/assets/img/news/01.jpg'" alt="news-img" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <div class="news-content p-4">
                                <div class="post-list d-flex align-items-center justify-content-between mb-3">
                                    <span class="badge" style="background-color: rgba(140, 198, 63, 0.1); color: #8cc63f; padding: 6px 12px; border-radius: 50px; font-size: 11px; font-weight: 700;">{{ post.category ? post.category.name : 'Uncategorized' }}</span>
                                    <p class="mb-0" style="font-size: 12px; font-weight: 600; color: #6c757d; text-transform: uppercase;">{{ formatDate(post.published_at) }}</p>
                                </div>
                                <h3 style="font-size: 20px; font-weight: 700; line-height: 1.4; margin-bottom: 15px;">
                                    <Link :href="`/news/${post.slug}`" class="text-dark hover-green" style="transition: color 0.3s ease;">{{ post.title }}</Link>
                                </h3>
                                <p class="text-muted fs-14 mb-4">
                                    {{ post.excerpt || (post.content.substring(0, 100) + '...') }}
                                </p>
                                <div class="author-items d-flex align-items-center justify-content-between border-top pt-3">
                                    <div class="author-image d-flex align-items-center gap-3">
                                        <div class="author-img bg-cover"
                                            :style="`width: 40px; height: 40px; border-radius: 50%; background-image: url('${post.user && post.user.avatar ? '/storage/' + post.user.avatar : '/assets/img/news/post-1.png'}'); background-color: #f1f8e9;`"></div>
                                        <div class="content">
                                            <h6 class="mb-0 fw-bold" style="font-size: 14px;">{{ post.user ? post.user.name : 'Admin' }}</h6>
                                            <p class="mb-0 text-muted" style="font-size: 11px;">Author</p>
                                        </div>
                                    </div>
                                    <Link :href="`/news/${post.slug}`" class="link-btn" style="width: 35px; height: 35px; border-radius: 50%; background-color: rgba(140, 198, 63, 0.1); color: #8cc63f; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease;">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="pagination-wrapper mt-5 d-flex justify-content-center">
                    <nav aria-label="Page navigation">
                        <ul class="pagination gap-2 border-0">
                            <li v-for="link in posts.links" :key="link.label" class="page-item" :class="{ 'active': link.active, 'disabled': !link.url }">
                                <Link 
                                    v-if="link.url" 
                                    :href="link.url" 
                                    class="page-link rounded-circle d-flex align-items-center justify-content-center" 
                                    style="width: 45px; height: 45px; font-weight: 700;"
                                    :style="link.active ? 'background-color: #8cc63f; border-color: #8cc63f; color: white;' : 'background-color: #f8f9fa; border: 1px solid #ddd; color: #0b1126;'"
                                    v-html="link.label"
                                ></Link>
                                <span 
                                    v-else 
                                    class="page-link rounded-circle d-flex align-items-center justify-content-center" 
                                    style="width: 45px; height: 45px; background-color: #f8f9fa; border: 1px solid #ddd; color: #ccc;"
                                    v-html="link.label"
                                ></span>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </section>
    </MainLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3'
import MainLayout from '../../Layouts/MainLayout.vue'

const props = defineProps({
    posts: Object
})

function formatDate(dateString) {
    if (!dateString) return '-'
    const date = new Date(dateString)
    return date.toLocaleDateString('en-US', { day: '2-digit', month: 'long', year: 'numeric' })
}
</script>

<style scoped>
.hover-green:hover {
    color: #8cc63f !important;
}

.link-btn:hover {
    background-color: #8cc63f !important;
    color: white !important;
    transform: translateX(3px);
}

.page-link:hover:not(.active) {
    background-color: #f1f8e9 !important;
    border-color: #8cc63f !important;
    color: #8cc63f !important;
}
</style>
