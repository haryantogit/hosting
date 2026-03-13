<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Feature;
use App\Models\Menu;
use App\Models\Product;
use App\Models\Server;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\Hero;
use App\Models\HeaderSetting;
use App\Models\PopupBanner;
use App\Models\GeneralSetting;
use App\Models\Brand;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
    // ─── Dashboard ─────────────────────────────────────────
    public function dashboard()
    {
        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'servers' => Server::count(),
                'users' => User::count(),
                'products' => Product::count(),
                'features' => Feature::count(),
                'heroes' => Hero::count(),
            ],
        ]);
    }

    // ─── Servers ───────────────────────────────────────────
    public function servers()
    {
        return Inertia::render('Admin/Servers', [
            'servers' => Server::latest()->get(),
        ]);
    }

    public function storeServer(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'panel_url' => 'required|url',
            'api_key' => 'required',
            'is_active' => 'boolean',
        ]);
        Server::create($data);
        return redirect()->back()->with('success', 'Server created.');
    }

    public function updateServer(Request $request, Server $server)
    {
        $data = $request->validate([
            'name' => 'required',
            'panel_url' => 'required|url',
            'api_key' => 'required',
            'is_active' => 'boolean',
        ]);
        $server->update($data);
        return redirect()->back()->with('success', 'Server updated.');
    }

    public function deleteServer(Server $server)
    {
        $server->delete();
        return redirect()->back()->with('success', 'Server deleted.');
    }

    // ─── Users ─────────────────────────────────────────────
    public function users()
    {
        return Inertia::render('Admin/Users', [
            'users' => User::latest()->get(),
        ]);
    }

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);
        $data['password'] = bcrypt($data['password']);
        User::create($data);
        return redirect()->back()->with('success', 'User created.');
    }

    public function updateUser(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6',
        ]);
        if (!empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }
        $user->update($data);
        return redirect()->back()->with('success', 'User updated.');
    }

    public function deleteUser(User $user)
    {
        $user->delete();
        return redirect()->back()->with('success', 'User deleted.');
    }

    // ─── Products ──────────────────────────────────────────
    public function products()
    {
        return Inertia::render('Admin/Products', [
            'products' => Product::latest()->get(),
        ]);
    }

    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'description' => 'nullable',
            'price_monthly' => 'required|numeric',
            'price_yearly' => 'required|numeric',
            'original_price_monthly' => 'nullable|numeric',
            'original_price_yearly' => 'nullable|numeric',
            'discount_badge' => 'nullable|string',
            'promo_text' => 'nullable|string',
            'button_text' => 'nullable|string',
            'terms_monthly' => 'nullable|string',
            'terms_yearly' => 'nullable|string',
            'features' => 'nullable',
            'is_active' => 'boolean',
            'is_popular' => 'boolean',
        ]);
        if (is_string($data['features'] ?? null)) {
            $data['features'] = array_values(array_filter(array_map('trim', explode("\n", $data['features']))));
        }
        Product::create($data);
        return redirect()->back()->with('success', 'Product created.');
    }

    public function updateProduct(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required',
            'description' => 'nullable',
            'price_monthly' => 'required|numeric',
            'price_yearly' => 'required|numeric',
            'original_price_monthly' => 'nullable|numeric',
            'original_price_yearly' => 'nullable|numeric',
            'discount_badge' => 'nullable|string',
            'promo_text' => 'nullable|string',
            'button_text' => 'nullable|string',
            'terms_monthly' => 'nullable|string',
            'terms_yearly' => 'nullable|string',
            'features' => 'nullable',
            'is_active' => 'boolean',
            'is_popular' => 'boolean',
        ]);
        if (is_string($data['features'] ?? null)) {
            $data['features'] = array_values(array_filter(array_map('trim', explode("\n", $data['features']))));
        }
        
        $product->update($data);
        return redirect()->back()->with('success', 'Product updated.');
    }

    public function deleteProduct(Product $product)
    {
        $product->delete();
        return redirect()->back()->with('success', 'Product deleted.');
    }

    public function cloneProduct(Product $product)
    {
        $newProduct = $product->replicate();
        $newProduct->name = $product->name . ' - Copy';
        $newProduct->save();

        return redirect()->back()->with('success', 'Product duplicated successfully.');
    }

    // ─── Menus ─────────────────────────────────────────────
    public function menus()
    {
        return Inertia::render('Admin/Menus', [
            'menus' => Menu::with('children')->whereNull('parent_id')->orderBy('order')->get(),
            'allMenus' => Menu::orderBy('order')->get(),
        ]);
    }

    public function storeMenu(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'url' => 'nullable',
            'parent_id' => 'nullable|exists:menus,id',
            'order' => 'integer',
            'is_active' => 'boolean',
            'description' => 'nullable',
            'is_megamenu' => 'boolean',
            'icon' => 'nullable|image|max:2048',
            'megamenu_image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('icon')) {
            $data['icon'] = $request->file('icon')->store('menus', 'public');
        }

        if ($request->hasFile('megamenu_image')) {
            $data['megamenu_image'] = $request->file('megamenu_image')->store('menus', 'public');
        }

        Menu::create($data);
        return redirect()->back()->with('success', 'Menu created.');
    }

    public function updateMenu(Request $request, Menu $menu)
    {
        $data = $request->validate([
            'title' => 'required',
            'url' => 'nullable',
            'parent_id' => 'nullable|exists:menus,id',
            'order' => 'integer',
            'is_active' => 'boolean',
            'description' => 'nullable',
            'is_megamenu' => 'boolean',
            'icon' => 'nullable|image|max:2048',
            'megamenu_image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('icon')) {
            $data['icon'] = $request->file('icon')->store('menus', 'public');
        }

        if ($request->hasFile('megamenu_image')) {
            $data['megamenu_image'] = $request->file('megamenu_image')->store('menus', 'public');
        }

        // Swap order if another menu at the same level already has this order number
        $newOrder = $data['order'] ?? $menu->order;
        $oldOrder = $menu->order;

        if ($newOrder !== $oldOrder) {
            $conflicting = Menu::where('id', '!=', $menu->id)
                ->where('parent_id', $menu->parent_id)
                ->where('order', $newOrder)
                ->first();

            if ($conflicting) {
                $conflicting->update(['order' => $oldOrder]);
            }
        }

        $menu->update($data);
        return redirect()->back()->with('success', 'Menu updated.');
    }

    public function deleteMenu(Menu $menu)
    {
        $menu->delete();
        return redirect()->back()->with('success', 'Menu deleted.');
    }

    // ─── Features ──────────────────────────────────────────
    public function features()
    {
        Log::info('Admin Features page hit');
        return Inertia::render('Admin/Features', [
            'features' => Feature::latest()->get(),
        ]);
    }

    public function storeFeature(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'icon' => 'nullable|image|max:2048',
            'link' => 'nullable|string',
            'section' => 'nullable|string',
        ]);

        if ($request->hasFile('icon')) {
            $data['icon'] = $request->file('icon')->store('features', 'public');
        }

        Feature::create($data);
        return redirect()->back()->with('success', 'Feature created.');
    }

    public function updateFeature(Request $request, Feature $feature)
    {
        $data = $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'icon' => 'nullable|image|max:2048',
            'link' => 'nullable|string',
            'section' => 'nullable|string',
        ]);

        if ($request->hasFile('icon')) {
            if ($feature->icon) {
                Storage::disk('public')->delete($feature->icon);
            }
            $data['icon'] = $request->file('icon')->store('features', 'public');
        }

        $feature->update($data);
        return redirect()->back()->with('success', 'Feature updated.');
    }

    public function cloneFeature(Feature $feature)
    {
        Log::info('Cloning feature triggered', ['id' => $feature->id, 'title' => $feature->title]);
        $newFeature = $feature->replicate();
        $newFeature->title = $newFeature->title . ' (Copy)';
        
        if ($feature->icon && Storage::disk('public')->exists($feature->icon)) {
            $extension = pathinfo($feature->icon, PATHINFO_EXTENSION);
            $newIconPath = 'features/' . uniqid() . '.' . $extension;
            Storage::disk('public')->copy($feature->icon, $newIconPath);
            $newFeature->icon = $newIconPath;
        }

        $newFeature->save();
        return redirect()->back()->with('success', 'Feature duplicated successfully.');
    }

    public function deleteFeature(Feature $feature)
    {
        if ($feature->icon) {
            Storage::disk('public')->delete($feature->icon);
        }
        $feature->delete();
        return redirect()->back()->with('success', 'Feature deleted.');
    }

    // ─── Testimonials ──────────────────────────────────────
    public function testimonials()
    {
        return Inertia::render('Admin/Testimonials', [
            'testimonials' => Testimonial::latest()->get(),
        ]);
    }

    public function storeTestimonial(Request $request)
    {
        $data = $request->validate([
            'client_name' => 'required',
            'company' => 'nullable',
            'content' => 'required',
            'rating' => 'required|integer|min:1|max:5',
            'avatar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('testimonials', 'public');
        }

        Testimonial::create($data);
        return redirect()->back()->with('success', 'Testimonial created.');
    }

    public function updateTestimonial(Request $request, Testimonial $testimonial)
    {
        $data = $request->validate([
            'client_name' => 'required',
            'company' => 'nullable',
            'content' => 'required',
            'rating' => 'required|integer|min:1|max:5',
            'avatar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            if ($testimonial->avatar) {
                Storage::disk('public')->delete($testimonial->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('testimonials', 'public');
        }

        $testimonial->update($data);
        return redirect()->back()->with('success', 'Testimonial updated.');
    }

    public function deleteTestimonial(Testimonial $testimonial)
    {
        if ($testimonial->avatar) {
            Storage::disk('public')->delete($testimonial->avatar);
        }
        $testimonial->delete();
        return redirect()->back()->with('success', 'Testimonial deleted.');
    }

    public function cloneTestimonial(Testimonial $testimonial)
    {
        $newTestimonial = $testimonial->replicate();
        $newTestimonial->client_name = $newTestimonial->client_name . ' (Copy)';

        if ($testimonial->avatar && Storage::disk('public')->exists($testimonial->avatar)) {
            $extension = pathinfo($testimonial->avatar, PATHINFO_EXTENSION);
            $newAvatarPath = 'testimonials/' . uniqid() . '.' . $extension;
            Storage::disk('public')->copy($testimonial->avatar, $newAvatarPath);
            $newTestimonial->avatar = $newAvatarPath;
        }

        $newTestimonial->save();
        return redirect()->back()->with('success', 'Testimonial duplicated.');
    }

    // ─── FAQs ──────────────────────────────────────────────
    public function faqs()
    {
        return Inertia::render('Admin/Faqs', [
            'faqs' => Faq::latest()->get(),
        ]);
    }

    public function storeFaq(Request $request)
    {
        $data = $request->validate([
            'question' => 'required',
            'answer' => 'required',
            'is_active' => 'boolean',
        ]);
        Faq::create($data);
        return redirect()->back()->with('success', 'FAQ created.');
    }

    public function updateFaq(Request $request, Faq $faq)
    {
        $data = $request->validate([
            'question' => 'required',
            'answer' => 'required',
            'is_active' => 'boolean',
        ]);
        $faq->update($data);
        return redirect()->back()->with('success', 'FAQ updated.');
    }

    public function deleteFaq(Faq $faq)
    {
        $faq->delete();
        return redirect()->back()->with('success', 'FAQ deleted.');
    }

    public function cloneFaq(Faq $faq)
    {
        $newFaq = $faq->replicate();
        $newFaq->question = $newFaq->question . ' (Copy)';
        $newFaq->save();
        return redirect()->back()->with('success', 'FAQ duplicated.');
    }

    // ─── Heroes ──────────────────────────────────────────────
    public function heroes()
    {
        return Inertia::render('Admin/Heroes', [
            'heroes' => Hero::latest()->get(),
        ]);
    }

    public function storeHero(Request $request)
    {
        $data = $request->validate([
            'badge_text' => 'nullable',
            'title' => 'nullable',
            'subtitle' => 'nullable',
            'button_text' => 'nullable',
            'button_link' => 'nullable',
            'background_image' => 'nullable|image',
            'illustration_image' => 'nullable|image',
            'is_active' => 'boolean',
        ]);
        
        if ($request->hasFile('background_image')) {
            $data['background_image'] = '/storage/' . $request->file('background_image')->store('heroes', 'public');
        }
        
        if ($request->hasFile('illustration_image')) {
            $data['illustration_image'] = '/storage/' . $request->file('illustration_image')->store('heroes', 'public');
        }
        
        Hero::create($data);
        return redirect()->back()->with('success', 'Hero created.');
    }

    public function updateHero(Request $request, Hero $hero)
    {
        $data = $request->validate([
            'badge_text' => 'nullable',
            'title' => 'nullable',
            'subtitle' => 'nullable',
            'button_text' => 'nullable',
            'button_link' => 'nullable',
            'background_image' => 'nullable|image',
            'illustration_image' => 'nullable|image',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('background_image')) {
            $data['background_image'] = '/storage/' . $request->file('background_image')->store('heroes', 'public');
        } else {
            unset($data['background_image']);
        }
        
        if ($request->hasFile('illustration_image')) {
            $data['illustration_image'] = '/storage/' . $request->file('illustration_image')->store('heroes', 'public');
        } else {
            unset($data['illustration_image']);
        }

        $hero->update($data);
        return redirect()->back()->with('success', 'Hero updated.');
    }

    public function deleteHero(Hero $hero)
    {
        $hero->delete();
        return redirect()->back()->with('success', 'Hero deleted.');
    }

    public function duplicateHero(Hero $hero)
    {
        $newHero = $hero->replicate();
        $newHero->title = ($hero->title ?? 'Hero') . ' (Copy)';
        $newHero->is_active = false;
        $newHero->save();
        return redirect()->back()->with('success', 'Hero duplicated.');
    }

    // ─── Popup Banners ─────────────────────────────────────
    public function popupBanners()
    {
        return Inertia::render('Admin/PopupBanners', [
            'banners' => PopupBanner::latest()->get()
        ]);
    }

    public function storePopupBanner(Request $request)
    {
        $data = $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'title' => 'nullable|string',
            'link' => 'nullable|string',
            'is_active' => 'boolean',
            'display_frequency' => 'nullable|string',
            'display_interval_minutes' => 'nullable|integer',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('banners', 'public');
        }

        PopupBanner::create($data);
        return redirect()->back()->with('success', 'Banner created.');
    }

    public function updatePopupBanner(Request $request, $id)
    {
        $banner = PopupBanner::findOrFail($id);
        $data = $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'title' => 'nullable|string',
            'link' => 'nullable|string',
            'is_active' => 'boolean',
            'display_frequency' => 'nullable|string',
            'display_interval_minutes' => 'nullable|integer',
        ]);

        if ($request->hasFile('image')) {
            if ($banner->image) {
                Storage::disk('public')->delete($banner->image);
            }
            $data['image'] = $request->file('image')->store('banners', 'public');
        } else {
            unset($data['image']);
        }

        $banner->update($data);
        return redirect()->back()->with('success', 'Banner updated.');
    }

    public function deletePopupBanner($id)
    {
        $banner = PopupBanner::findOrFail($id);
        if ($banner->image) {
            Storage::disk('public')->delete($banner->image);
        }
        $banner->delete();
        return redirect()->back()->with('success', 'Banner deleted.');
    }

    // ─── General Settings ─────────────────────────────────
    public function generalSettings()
    {
        return Inertia::render('Admin/GeneralSettings', [
            'settings' => GeneralSetting::first() ?: new GeneralSetting(),
        ]);
    }

    public function updateGeneralSettings(Request $request)
    {
        $setting = GeneralSetting::first();

        $data = $request->validate([
            'app_name' => 'nullable|string',
            'email' => 'nullable|string|email',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'working_hours' => 'nullable|string',
            'quote_link' => 'nullable|string|url',
            'facebook_url' => 'nullable|string|url',
            'twitter_url' => 'nullable|string|url',
            'linkedin_url' => 'nullable|string|url',
            'youtube_url' => 'nullable|string|url',
            'instagram_url' => 'nullable|string|url',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'favicon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,ico,webp|max:1024',
        ]);

        if ($request->hasFile('logo')) {
            if ($setting && $setting->logo) {
                Storage::disk('public')->delete($setting->logo);
            }
            $data['logo'] = $request->file('logo')->store('settings', 'public');
        } else {
            unset($data['logo']);
        }

        if ($request->hasFile('favicon')) {
            if ($setting && $setting->favicon) {
                Storage::disk('public')->delete($setting->favicon);
            }
            $data['favicon'] = $request->file('favicon')->store('settings', 'public');
        } else {
            unset($data['favicon']);
        }

        if (!$setting) {
            GeneralSetting::create($data);
        } else {
            $setting->update($data);
        }

        return redirect()->back()->with('success', 'General settings updated.');
    }

    // ─── Brands ───────────────────────────────────────────
    public function brands()
    {
        return Inertia::render('Admin/Brands', [
            'brands' => Brand::latest()->get(),
        ]);
    }

    public function storeBrand(Request $request)
    {
        Log::info('Storing brand', $request->all());
        try {
            $data = $request->validate([
                'name' => 'nullable|string',
                'logo_path' => 'required|image|max:2048',
                'is_active' => 'boolean',
            ]);

            if ($request->hasFile('logo_path')) {
                $data['logo_path'] = $request->file('logo_path')->store('brands', 'public');
            }

            $brand = Brand::create($data);
            Log::info('Brand created successfully', ['id' => $brand->id]);
            return redirect()->back()->with('success', 'Brand created.');
        } catch (\Exception $e) {
            Log::error('Error storing brand: ' . $e->getMessage());
            throw $e;
        }
    }

    public function updateBrand(Request $request, Brand $brand)
    {
        Log::info('Updating brand', ['id' => $brand->id, 'request' => $request->all()]);
        try {
            $data = $request->validate([
                'name' => 'nullable|string',
                'logo_path' => 'nullable|image|max:2048',
                'is_active' => 'boolean',
            ]);

            if ($request->hasFile('logo_path')) {
                if ($brand->logo_path) {
                    Storage::disk('public')->delete($brand->logo_path);
                }
                $data['logo_path'] = $request->file('logo_path')->store('brands', 'public');
            } else {
                unset($data['logo_path']);
            }

            $brand->update($data);
            Log::info('Brand updated successfully', ['id' => $brand->id]);
            return redirect()->back()->with('success', 'Brand updated.');
        } catch (\Exception $e) {
            Log::error('Error updating brand: ' . $e->getMessage());
            throw $e;
        }
    }

    public function deleteBrand(Brand $brand)
    {
        if ($brand->logo_path) {
            Storage::disk('public')->delete($brand->logo_path);
        }
        $brand->delete();
        return redirect()->back()->with('success', 'Brand deleted.');
    }

    public function cloneBrand(Brand $brand)
    {
        $newBrand = $brand->replicate();
        $newBrand->name = ($brand->name ?? 'Brand') . ' (Copy)';

        if ($brand->logo_path && Storage::disk('public')->exists($brand->logo_path)) {
            $extension = pathinfo($brand->logo_path, PATHINFO_EXTENSION);
            $newLogoPath = 'brands/' . uniqid() . '.' . $extension;
            Storage::disk('public')->copy($brand->logo_path, $newLogoPath);
            $newBrand->logo_path = $newLogoPath;
        }

        $newBrand->save();
        return redirect()->back()->with('success', 'Brand duplicated.');
    }
}
