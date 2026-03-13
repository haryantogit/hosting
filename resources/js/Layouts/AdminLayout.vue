<template>
    <div>
        <!-- Navigation Menu -->
        <nav class="nxl-navigation">
            <div class="navbar-wrapper">
                <div class="m-header">
                    <Link href="/dashboard" class="b-brand">
                        <template v-if="$page.props.general_settings.logo">
                            <img :src="'/storage/' + $page.props.general_settings.logo" alt="Logo" class="logo logo-lg" style="max-height: 40px; width: auto; object-fit: contain;" />
                            <img :src="$page.props.general_settings.favicon ? '/storage/' + $page.props.general_settings.favicon : '/storage/' + $page.props.general_settings.logo" alt="Logo" class="logo logo-sm" style="max-height: 35px; width: auto; object-fit: contain;" />
                        </template>
                        <template v-else>
                            <img :src="$page.props.general_settings.favicon ? '/storage/' + $page.props.general_settings.favicon : '/admin-assets/images/logo-icon.png'" alt="Logo" class="logo logo-sm" style="max-height: 35px; width: auto; object-fit: contain;" />
                            <span class="logo-text d-none d-sm-inline-block">{{ $page.props.general_settings.app_name || 'Admin Panel' }}</span>
                        </template>
                    </Link>
                </div>
                <div class="navbar-content">
                    <ul class="nxl-navbar">
                        <li class="nxl-item nxl-caption">
                            <label>Navigation</label>
                        </li>
                        <li class="nxl-item" :class="{ active: isActive('/dashboard') }">
                            <Link href="/dashboard" class="nxl-link">
                                <span class="nxl-micon"><i class="feather-airplay"></i></span>
                                <span class="nxl-mtext">Dashboard</span>
                            </Link>
                        </li>
                        <li class="nxl-item nxl-caption">
                            <label>Management</label>
                        </li>
                        <li class="nxl-item" :class="{ active: isActive('/manage/servers') }">
                            <Link href="/manage/servers" class="nxl-link">
                                <span class="nxl-micon"><i class="feather-server"></i></span>
                                <span class="nxl-mtext">Servers</span>
                            </Link>
                        </li>
                        <li class="nxl-item" :class="{ active: isActive('/manage/users') }">
                            <Link href="/manage/users" class="nxl-link">
                                <span class="nxl-micon"><i class="feather-users"></i></span>
                                <span class="nxl-mtext">Users</span>
                            </Link>
                        </li>
                        <li class="nxl-item" :class="{ active: isActive('/manage/products') }">
                            <Link href="/manage/products" class="nxl-link">
                                <span class="nxl-micon"><i class="feather-box"></i></span>
                                <span class="nxl-mtext">Products</span>
                            </Link>
                        </li>
                        <li class="nxl-item" :class="{ active: isActive('/manage/menus') }">
                            <Link href="/manage/menus" class="nxl-link">
                                <span class="nxl-micon"><i class="feather-menu"></i></span>
                                <span class="nxl-mtext">Menus</span>
                            </Link>
                        </li>
                        <li class="nxl-item" :class="{ active: isActive('/manage/features') }">
                            <Link href="/manage/features" class="nxl-link">
                                <span class="nxl-micon"><i class="feather-star"></i></span>
                                <span class="nxl-mtext">Features</span>
                            </Link>
                        </li>
                        <li class="nxl-item" :class="{ active: isActive('/manage/heroes') }">
                            <Link href="/manage/heroes" class="nxl-link">
                                <span class="nxl-micon"><i class="feather-image"></i></span>
                                <span class="nxl-mtext">Hero Section</span>
                            </Link>
                        </li>
                        <li class="nxl-item" :class="{ active: isActive('/manage/brands') }">
                            <Link href="/manage/brands" class="nxl-link">
                                <span class="nxl-micon"><i class="feather-target"></i></span>
                                <span class="nxl-mtext">Brands</span>
                            </Link>
                        </li>
                        <li class="nxl-item" :class="{ active: isActive('/manage/testimonials') }">
                            <Link href="/manage/testimonials" class="nxl-link">
                                <span class="nxl-micon"><i class="feather-message-square"></i></span>
                                <span class="nxl-mtext">Testimonials</span>
                            </Link>
                        </li>
                        <li class="nxl-item" :class="{ active: isActive('/manage/faqs') }">
                            <Link href="/manage/faqs" class="nxl-link">
                                <span class="nxl-micon"><i class="feather-help-circle"></i></span>
                                <span class="nxl-mtext">FAQs</span>
                            </Link>
                        </li>
                        <li class="nxl-item nxl-caption">
                            <label>News Management</label>
                        </li>
                        <li class="nxl-item" :class="{ active: isActive('/manage/posts') }">
                            <Link href="/manage/posts" class="nxl-link">
                                <span class="nxl-micon"><i class="feather-edit-3"></i></span>
                                <span class="nxl-mtext">Berita</span>
                            </Link>
                        </li>
                        <li class="nxl-item" :class="{ active: isActive('/manage/categories') }">
                            <Link href="/manage/categories" class="nxl-link">
                                <span class="nxl-micon"><i class="feather-layers"></i></span>
                                <span class="nxl-mtext">Kategori</span>
                            </Link>
                        </li>
                        <li class="nxl-item nxl-caption">
                            <label>Settings</label>
                        </li>
                        <li class="nxl-item" :class="{ active: isActive('/manage/general-settings') }">
                            <Link href="/manage/general-settings" class="nxl-link">
                                <span class="nxl-micon"><i class="feather-settings"></i></span>
                                <span class="nxl-mtext">General Settings</span>
                            </Link>
                        </li>
                        <li class="nxl-item" :class="{ active: isActive('/manage/popup-banners') }">
                            <Link href="/manage/popup-banners" class="nxl-link">
                                <span class="nxl-micon"><i class="feather-image"></i></span>
                                <span class="nxl-mtext">Popup Banners</span>
                            </Link>
                        </li>
                        <li class="nxl-item">
                            <a href="/" class="nxl-link" target="_blank">
                                <span class="nxl-micon"><i class="feather-globe"></i></span>
                                <span class="nxl-mtext">Lihat Website</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Header -->
        <header class="nxl-header">
            <div class="header-wrapper">
                <div class="header-left d-flex align-items-center gap-4">
                    <a href="javascript:void(0);" class="nxl-head-mobile-toggler" id="mobile-collapse">
                        <i class="feather-menu" v-show="!isSidebarMini"></i>
                        <i class="feather-arrow-right" v-show="isSidebarMini"></i>
                    </a>
                    <div class="nxl-navigation-toggle">
                        <a href="javascript:void(0);" @click="toggleSidebar" v-show="!isSidebarMini">
                            <i class="feather-menu"></i>
                        </a>
                        <a href="javascript:void(0);" @click="toggleSidebar" v-show="isSidebarMini">
                            <i class="feather-arrow-right"></i>
                        </a>
                    </div>
                    <div class="nxl-lavel-mega-menu-toggle d-flex d-lg-none">
                        <a href="javascript:void(0);" id="nxl-lavel-mega-menu-open">
                            <i class="feather-align-left"></i>
                        </a>
                    </div>
                    <div class="nxl-drp-link nxl-lavel-mega-menu">
                        <div class="nxl-lavel-mega-menu-toggle d-flex d-lg-none">
                            <a href="javascript:void(0)" id="nxl-lavel-mega-menu-hide">
                                <i class="feather-arrow-left me-2"></i>
                                <span>Back</span>
                            </a>
                        </div>
                        <div class="nxl-lavel-mega-menu-wrapper d-flex gap-3">
                            <div class="nxl-h-item d-none d-md-flex align-items-center">
                                <div class="p-2 border rounded bg-light-subtle d-flex align-items-center gap-2" style="font-size: 13px; font-weight: 600; color: #0b1126; min-width: 250px;">
                                    <i class="feather-clock text-primary"></i>
                                    <span>{{ currentTime }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="header-right ms-auto">
                    <div class="d-flex align-items-center gap-1">
                        <div class="dropdown nxl-h-item nxl-header-search">
                            <a href="javascript:void(0);" class="nxl-head-link me-0" data-bs-toggle="dropdown" data-bs-auto-close="outside">
                                <i class="feather-search"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end nxl-h-dropdown nxl-search-dropdown">
                                <div class="input-group search-form">
                                    <span class="input-group-text">
                                        <i class="feather-search fs-6 text-muted"></i>
                                    </span>
                                    <input type="text" class="form-control search-input-field" placeholder="Search...." />
                                    <span class="input-group-text">
                                        <button type="button" class="btn-close"></button>
                                    </span>
                                </div>
                                <div class="dropdown-divider mt-0"></div>
                                <div class="search-items-wrapper">
                                    <div class="searching-for px-4 py-2">
                                        <p class="fs-11 fw-medium text-muted">I'm searching for...</p>
                                        <div class="d-flex flex-wrap gap-1">
                                            <a href="javascript:void(0);" class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Projects</a>
                                            <a href="javascript:void(0);" class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Leads</a>
                                            <a href="javascript:void(0);" class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Contacts</a>
                                            <a href="javascript:void(0);" class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Inbox</a>
                                            <a href="javascript:void(0);" class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Invoices</a>
                                            <a href="javascript:void(0);" class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Tasks</a>
                                            <a href="javascript:void(0);" class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Customers</a>
                                            <a href="javascript:void(0);" class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Notes</a>
                                            <a href="javascript:void(0);" class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Affiliate</a>
                                            <a href="javascript:void(0);" class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Storage</a>
                                            <a href="javascript:void(0);" class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Calendar</a>
                                        </div>
                                    </div>
                                    <div class="dropdown-divider"></div>
                                    <div class="recent-result px-4 py-2">
                                        <h4 class="fs-13 fw-normal text-gray-600 mb-3">Recent <span class="badge small bg-gray-200 rounded ms-1 text-dark">3</span></h4>
                                        <div class="d-flex align-items-center justify-content-between mb-4">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="avatar-text rounded">
                                                    <i class="feather-airplay"></i>
                                                </div>
                                                <div>
                                                    <a href="javascript:void(0);" class="font-body fw-bold d-block mb-1">CRM dashboard redesign</a>
                                                    <p class="fs-11 text-muted mb-0">Home / project / crm</p>
                                                </div>
                                            </div>
                                            <div>
                                                <a href="javascript:void(0);" class="badge border rounded text-dark">/<i class="feather-command ms-1 fs-10"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="dropdown-divider my-3"></div>
                                    <a href="javascript:void(0);" class="p-3 fs-10 fw-bold text-uppercase text-center d-block">Load More</a>
                                </div>
                            </div>
                        </div>

                        <div class="nxl-h-item d-none d-sm-flex">
                            <div class="full-screen-switcher">
                                <a href="javascript:void(0);" class="nxl-head-link me-0" onclick="$('body').fullScreenHelper('toggle');">
                                    <i class="feather-maximize maximize"></i>
                                    <i class="feather-minimize minimize"></i>
                                </a>
                            </div>
                        </div>
                        <div class="nxl-h-item dark-light-theme">
                            <a href="javascript:void(0);" class="nxl-head-link me-0 dark-button" v-show="!isDarkMode" @click="toggleTheme('dark')">
                                <i class="feather-moon"></i>
                            </a>
                            <a href="javascript:void(0);" class="nxl-head-link me-0 light-button" v-show="isDarkMode" @click="toggleTheme('light')">
                                <i class="feather-sun"></i>
                            </a>
                        </div>
                        <div class="dropdown nxl-h-item" @mouseenter="isTimesheetsOpen = true" @mouseleave="isTimesheetsOpen = false" :class="{ show: isTimesheetsOpen }">
                            <a href="javascript:void(0);" @click="isTimesheetsOpen = !isTimesheetsOpen" class="nxl-head-link me-0" role="button">
                                <i class="feather-clock"></i>
                                <span class="badge bg-success nxl-h-badge">2</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end nxl-h-dropdown nxl-timesheets-menu" :class="{ show: isTimesheetsOpen }" :style="isTimesheetsOpen ? { position: 'absolute', inset: '0px 0px auto auto', margin: '0px', transform: 'translate(0px, 58px)' } : {}">
                                <div class="d-flex justify-content-between align-items-center timesheets-head">
                                    <h6 class="fw-bold text-dark mb-0">Timesheets</h6>
                                </div>
                                <div class="d-flex justify-content-between align-items-center flex-column timesheets-body">
                                    <i class="feather-clock fs-1 mb-4"></i>
                                    <p class="text-muted">No started timers found yes!</p>
                                    <a href="javascript:void(0);" class="btn btn-sm btn-primary">Started Timer</a>
                                </div>
                                <div class="text-center timesheets-footer">
                                    <a href="javascript:void(0);" class="fs-13 fw-semibold text-dark">Alls Timesheets</a>
                                </div>
                            </div>
                        </div>
                        <div class="dropdown nxl-h-item" @mouseenter="isNotificationsOpen = true" @mouseleave="isNotificationsOpen = false" :class="{ show: isNotificationsOpen }">
                            <a href="javascript:void(0);" @click="isNotificationsOpen = !isNotificationsOpen" class="nxl-head-link me-3" role="button">
                                <i class="feather-bell"></i>
                                <span class="badge bg-danger nxl-h-badge">3</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end nxl-h-dropdown nxl-notifications-menu" :class="{ show: isNotificationsOpen }" :style="isNotificationsOpen ? { position: 'absolute', inset: '0px 0px auto auto', margin: '0px', transform: 'translate(0px, 58px)' } : {}">
                                <div class="d-flex justify-content-between align-items-center notifications-head">
                                    <h6 class="fw-bold text-dark mb-0">Notifications</h6>
                                    <a href="javascript:void(0);" class="fs-11 text-success text-end ms-auto" data-bs-toggle="tooltip" title="Make as Read">
                                        <i class="feather-check"></i>
                                        <span>Make as Read</span>
                                    </a>
                                </div>
                                <div class="notifications-item">
                                    <div class="notifications-desc">
                                        <a href="javascript:void(0);" class="font-body text-truncate-2-line"> <span class="fw-semibold text-dark">System</span> No new notifications.</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- User Dropdown -->
                        <div class="dropdown nxl-h-item" @mouseenter="isProfileOpen = true" @mouseleave="isProfileOpen = false" :class="{ show: isProfileOpen }">
                            <a href="javascript:void(0);" @click="isProfileOpen = !isProfileOpen" role="button">
                                <img src="/admin-assets/images/avatar/1.png" alt="user-image" class="img-fluid user-avtar si-40" />
                            </a>
                            <div class="dropdown-menu dropdown-menu-end nxl-h-dropdown nxl-user-dropdown" :class="{ show: isProfileOpen }" :style="isProfileOpen ? { position: 'absolute', inset: '0px 0px auto auto', margin: '0px', transform: 'translate(0px, 58px)' } : {}">
                                <div class="dropdown-header">
                                    <div class="d-flex align-items-center">
                                        <img src="/admin-assets/images/avatar/1.png" alt="user-image" class="img-fluid user-avtar si-55" />
                                        <div>
                                            <h6 class="text-dark mb-0">{{ $page.props.auth?.user?.name || 'Admin' }}</h6>
                                            <span class="fs-12 fw-normal text-muted">{{ $page.props.auth?.user?.email || '' }}</span>
                                        </div>
                                    </div>
                                </div>
                                <a class="dropdown-item" href="javascript:void(0);" @click="logout">
                                    <i class="feather-log-out"></i>
                                    <span>Logout</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="nxl-container" style="display:flex; flex-direction:column;">
            <div class="nxl-content" style="flex:1 0 auto;">
                <slot />
            </div>
            <!-- [ Footer ] start -->
            <footer class="footer">
                <p class="fs-11 text-muted fw-medium text-uppercase mb-0 copyright">
                    <span>Copyright © Digitalinity</span>
                    {{ new Date().getFullYear() }} 
                </p>
                <div class="d-flex align-items-center gap-4">
                    <a href="javascript:void(0);" class="fs-11 fw-semibold text-uppercase">Help</a>
                    <a href="javascript:void(0);" class="fs-11 fw-semibold text-uppercase">Terms</a>
                    <a href="javascript:void(0);" class="fs-11 fw-semibold text-uppercase">Privacy</a>
                </div>
            </footer>
            <!-- [ Footer ] end -->
        </main>
        
        <!-- Toast Notification -->
        <div v-if="showToast" class="admin-toast-container" :class="{ 'show': showToast }">
            <div class="admin-toast" :class="toastType">
                <div class="toast-icon">
                    <i v-if="toastType === 'success'" class="feather-check-circle"></i>
                    <i v-else class="feather-alert-circle"></i>
                </div>
                <div class="toast-content">
                    {{ toastMessage }}
                </div>
                <button class="toast-close" @click="showToast = false">
                    <i class="feather-x"></i>
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link, usePage, router } from '@inertiajs/vue3'
import { onMounted, ref } from 'vue'

const isDarkMode = ref(false)
const isSidebarMini = ref(false)
const isProfileOpen = ref(false)
const isTimesheetsOpen = ref(false)
const isNotificationsOpen = ref(false)
const currentTime = ref('')

function updateTime() {
    const now = new Date()
    const days = ['MINGGU', 'SENIN', 'SELASA', 'RABU', 'KAMIS', 'JUMAT', 'SABTU']
    const months = ['JANUARI', 'FEBRUARI', 'MARET', 'APRIL', 'MEI', 'JUNI', 'JULI', 'AGUSTUS', 'SEPTEMBER', 'OKTOBER', 'NOVEMBER', 'DESEMBER']
    
    const dayName = days[now.getDay()]
    const day = now.getDate()
    const monthName = months[now.getMonth()]
    const year = now.getFullYear()
    const time = now.toTimeString().split(' ')[0]
    
    currentTime.value = `${dayName}, ${day} ${monthName} ${year} | ${time}`
}

// Toast State
const showToast = ref(false)
const toastMessage = ref('')
const toastType = ref('success')
let toastTimeout = null

const page = usePage()

import { watch } from 'vue'

watch(() => page.props.flash, (flash) => {
    if (flash?.success || flash?.error) {
        toastMessage.value = flash.success || flash.error
        toastType.value = flash.success ? 'success' : 'error'
        showToast.value = true
        
        if (toastTimeout) clearTimeout(toastTimeout)
        toastTimeout = setTimeout(() => {
            showToast.value = false
        }, 5000)
    }
}, { deep: true, immediate: true })

function isActive(path) {
    return usePage().url.startsWith(path)
}

function logout() {
    router.post('/member/logout')
}

function toggleTheme(mode) {
    const htmlEl = document.documentElement
    if (mode === 'dark') {
        isDarkMode.value = true
        htmlEl.classList.add('app-skin-dark')
        localStorage.setItem('app-skin-dark', 'app-skin-dark')
    } else {
        isDarkMode.value = false
        htmlEl.classList.remove('app-skin-dark')
        localStorage.setItem('app-skin-dark', 'app-skin-light')
    }
}

function toggleSidebar() {
    isSidebarMini.value = !isSidebarMini.value
    const htmlEl = document.documentElement
    if (isSidebarMini.value) {
        htmlEl.classList.add('minimenu')
        localStorage.setItem('app-navigation-mini', 'true')
    } else {
        htmlEl.classList.remove('minimenu')
        localStorage.removeItem('app-navigation-mini')
    }
}

onMounted(() => {
    // Initial State from Local Storage
    const htmlEl = document.documentElement
    
    // Sync sidebar state from DOM class changes (e.g., from template JS resizing)
    const observer = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
            if (mutation.attributeName === 'class') {
                const isMini = htmlEl.classList.contains('minimenu')
                if (isSidebarMini.value !== isMini) {
                    isSidebarMini.value = isMini
                }
            }
        })
    })
    observer.observe(htmlEl, { attributes: true })
    
    // Close profile dropdown when clicking outside
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.nxl-user-dropdown') && !e.target.closest('.nxl-timesheets-menu') && !e.target.closest('.nxl-notifications-menu') && !e.target.closest('.dropdown.nxl-h-item')) {
            isProfileOpen.value = false
            isTimesheetsOpen.value = false
            isNotificationsOpen.value = false
        }
    })
    
    // 1. Dark Mode
    const currentTheme = localStorage.getItem('app-skin-dark') || 'app-skin-light'
    if (currentTheme === 'app-skin-dark') {
        isDarkMode.value = true
        htmlEl.classList.add('app-skin-dark')
    } else {
        isDarkMode.value = false
        htmlEl.classList.remove('app-skin-dark')
    }

    // 2. Sidebar Mini State
    if (localStorage.getItem('app-navigation-mini') === 'true') {
        isSidebarMini.value = true
        htmlEl.classList.add('minimenu')
    }

    // 2. Other Theme Settings (to ensure they persist across Inertia navigation)
    const appNavigation = localStorage.getItem('app-navigation')
    if (appNavigation) htmlEl.classList.add(appNavigation)

    const appHeader = localStorage.getItem('app-header')
    if (appHeader) htmlEl.classList.add(appHeader)

    const appSkin = localStorage.getItem('app-skin')
    if (appSkin) htmlEl.classList.add(appSkin)

    const fontFamily = localStorage.getItem('font-family')
    if (fontFamily) htmlEl.classList.add(fontFamily)

    updateTime()
    setInterval(updateTime, 1000)
})
</script>

<style>
/* Fix for Admin Modal Visibility */
.modal-backdrop.show {
    opacity: 0.5 !important;
    z-index: 10400 !important;
}
.modal {
    z-index: 10450 !important;
}
.modal.show {
    opacity: 1 !important;
    background-color: rgba(0,0,0,0.5) !important;
    display: block !important;
}
.modal-content {
    background-color: #ffffff !important;
    opacity: 1 !important;
    border: 1px solid rgba(0,0,0,0.2) !important;
    box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15) !important;
}

/* Admin Theme Overrides - Digitalinity Branding */
.nxl-navigation .nxl-navbar .nxl-item.active > .nxl-link {
    background: rgba(146, 208, 80, 0.15) !important;
    color: #92d050 !important;
}
.nxl-navigation .nxl-navbar .nxl-item.active > .nxl-link .nxl-micon i {
    color: #92d050 !important;
}
.btn-primary {
    background-color: #92d050 !important;
    border-color: #92d050 !important;
    color: #0b1126 !important;
}
.btn-primary:hover {
    background-color: #7bb53c !important;
    border-color: #7bb53c !important;
    color: #0b1126 !important;
}

/* Floating Toast Styles */
.admin-toast-container {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 99999;
    pointer-events: none;
    transition: all 0.3s ease;
    transform: translateX(120%);
}
.admin-toast-container.show {
    transform: translateX(0);
    pointer-events: auto;
}
.admin-toast {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px 20px;
    border-radius: 8px;
    background: #ffffff;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    min-width: 300px;
    max-width: 400px;
    border-left: 5px solid #92d050;
}
.admin-toast.error {
    border-left-color: #ea4d4d;
}
.toast-icon {
    font-size: 20px;
    display: flex;
}
.admin-toast.success .toast-icon i {
    color: #92d050;
}
.admin-toast.error .toast-icon i {
    color: #ea4d4d;
}
.toast-content {
    flex: 1;
    font-weight: 600;
    color: #0b1126;
}
.toast-close {
    background: none;
    border: none;
    padding: 4px;
    cursor: pointer;
    color: #adb5bd;
    transition: color 0.2s;
}
.toast-close:hover {
    color: #0b1126;
}
</style>
