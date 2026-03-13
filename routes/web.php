<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

// Redirect Filament admin to our custom dashboard
Route::get('/admin', function () {
    return redirect('/dashboard');
});
Route::get('/admin/login', function () {
    return redirect('/login');
});

Route::post('/member/login', [AuthController::class, 'login'])->name('member.login');
Route::post('/member/logout', [AuthController::class, 'logout'])->name('member.logout');

Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Servers
    Route::get('/manage/servers', [AdminController::class, 'servers'])->name('admin.servers');
    Route::post('/manage/servers', [AdminController::class, 'storeServer'])->name('admin.servers.store');
    Route::put('/manage/servers/{server}', [AdminController::class, 'updateServer'])->name('admin.servers.update');
    Route::delete('/manage/servers/{server}', [AdminController::class, 'deleteServer'])->name('admin.servers.delete');

    // Users
    Route::get('/manage/users', [AdminController::class, 'users'])->name('admin.users');
    Route::post('/manage/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::put('/manage/users/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('/manage/users/{user}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');

    // Products
    Route::get('/manage/products', [AdminController::class, 'products'])->name('admin.products');
    Route::post('/manage/products', [AdminController::class, 'storeProduct'])->name('admin.products.store');
    Route::post('/manage/products/{product}/update', [AdminController::class, 'updateProduct'])->name('admin.products.update');
    Route::delete('/manage/products/{product}', [AdminController::class, 'deleteProduct'])->name('admin.products.delete');
    Route::post('/manage/products/{product}/clone', [AdminController::class, 'cloneProduct'])->name('admin.products.clone');

    // Menus
    Route::get('/manage/menus', [AdminController::class, 'menus'])->name('admin.menus');
    Route::post('/manage/menus', [AdminController::class, 'storeMenu'])->name('admin.menus.store');
    Route::put('/manage/menus/{menu}', [AdminController::class, 'updateMenu'])->name('admin.menus.update');
    Route::delete('/manage/menus/{menu}', [AdminController::class, 'deleteMenu'])->name('admin.menus.delete');

    // Features
    Route::get('/manage/features', [AdminController::class, 'features'])->name('admin.features');
    Route::post('/manage/features', [AdminController::class, 'storeFeature'])->name('admin.features.store');
    Route::put('/manage/features/{feature}', [AdminController::class, 'updateFeature'])->name('admin.features.update');
    Route::post('/manage/features/{feature}/clone', [AdminController::class, 'cloneFeature'])->name('admin.features.clone');
    Route::delete('/manage/features/{feature}', [AdminController::class, 'deleteFeature'])->name('admin.features.delete');

    // Testimonials
    Route::get('/manage/testimonials', [AdminController::class, 'testimonials'])->name('admin.testimonials');
    Route::post('/manage/testimonials', [AdminController::class, 'storeTestimonial'])->name('admin.testimonials.store');
    Route::put('/manage/testimonials/{testimonial}', [AdminController::class, 'updateTestimonial'])->name('admin.testimonials.update');
    Route::delete('/manage/testimonials/{testimonial}', [AdminController::class, 'deleteTestimonial'])->name('admin.testimonials.delete');
    Route::post('/manage/testimonials/{testimonial}/clone', [AdminController::class, 'cloneTestimonial'])->name('admin.testimonials.clone');

    // FAQs
    Route::get('/manage/faqs', [AdminController::class, 'faqs'])->name('admin.faqs');
    Route::post('/manage/faqs', [AdminController::class, 'storeFaq'])->name('admin.faqs.store');
    Route::put('/manage/faqs/{faq}', [AdminController::class, 'updateFaq'])->name('admin.faqs.update');
    Route::delete('/manage/faqs/{faq}', [AdminController::class, 'deleteFaq'])->name('admin.faqs.delete');
    Route::post('/manage/faqs/{faq}/clone', [AdminController::class, 'cloneFaq'])->name('admin.faqs.clone');

    // Heroes
    Route::get('/manage/heroes', [AdminController::class, 'heroes'])->name('admin.heroes');
    Route::post('/manage/heroes', [AdminController::class, 'storeHero'])->name('admin.heroes.store');
    Route::put('/manage/heroes/{hero}', [AdminController::class, 'updateHero'])->name('admin.heroes.update');
    Route::delete('/manage/heroes/{hero}', [AdminController::class, 'deleteHero'])->name('admin.heroes.delete');
    Route::post('/manage/heroes/{hero}/duplicate', [AdminController::class, 'duplicateHero'])->name('admin.heroes.duplicate');

    // Popup Banners
    Route::get('/manage/popup-banners', [AdminController::class, 'popupBanners'])->name('admin.popup-banners');
    Route::post('/manage/popup-banners', [AdminController::class, 'storePopupBanner']);
    Route::post('/manage/popup-banners/{id}/update', [AdminController::class, 'updatePopupBanner'])->name('admin.popup-banners.update');
    Route::delete('/manage/popup-banners/{id}', [AdminController::class, 'deletePopupBanner'])->name('admin.popup-banners.delete');

    // Brands
    Route::get('/manage/brands', [AdminController::class, 'brands'])->name('admin.brands');
    Route::post('/manage/brands', [AdminController::class, 'storeBrand'])->name('admin.brands.store');
    Route::put('/manage/brands/{brand}', [AdminController::class, 'updateBrand'])->name('admin.brands.update');
    Route::delete('/manage/brands/{brand}', [AdminController::class, 'deleteBrand'])->name('admin.brands.delete');
    Route::post('/manage/brands/{brand}/clone', [AdminController::class, 'cloneBrand'])->name('admin.brands.clone');

    // General Settings
    Route::get('/manage/general-settings', [AdminController::class, 'generalSettings'])->name('admin.general-settings');
    Route::post('/manage/general-settings', [AdminController::class, 'updateGeneralSettings'])->name('admin.general-settings.update');

    // News Categories
    Route::get('/manage/categories', [CategoryController::class, 'index'])->name('admin.categories');
    Route::post('/manage/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
    Route::put('/manage/categories/{category}', [CategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('/manage/categories/{category}', [CategoryController::class, 'destroy'])->name('admin.categories.delete');

    // News Posts
    Route::get('/manage/posts', [PostController::class, 'index'])->name('admin.posts');
    Route::get('/manage/posts/create', [PostController::class, 'create'])->name('admin.posts.create');
    Route::post('/manage/posts', [PostController::class, 'store'])->name('admin.posts.store');
    Route::get('/manage/posts/{post}/edit', [PostController::class, 'edit'])->name('admin.posts.edit');
    Route::post('/manage/posts/{post}/update', [PostController::class, 'update'])->name('admin.posts.update');
    Route::delete('/manage/posts/{post}', [PostController::class, 'destroy'])->name('admin.posts.delete');
    Route::post('/manage/posts/{post}/duplicate', [PostController::class, 'duplicate'])->name('admin.posts.duplicate');
});

// News Frontend
Route::get('/news', [PostController::class, 'listing'])->name('news.index');
Route::get('/news/{slug}', [PostController::class, 'show'])->name('news.show');
