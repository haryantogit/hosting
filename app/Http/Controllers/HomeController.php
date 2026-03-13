<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Menu;
use App\Models\Product;
use App\Models\Feature;
use App\Models\Testimonial;
use App\Models\Faq;
use App\Models\Hero;
use App\Models\Brand;
use App\Models\Post;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::where('is_active', true)->get();
        $features = Feature::all();
        $testimonials = Testimonial::all();
        $faqs = Faq::where('is_active', true)->get();
        $heroes = Hero::where('is_active', true)->get();
        $brands = Brand::where('is_active', true)->get();
        $posts = Post::with('category', 'user')
            ->where('is_published', true)
            ->latest('published_at')
            ->take(3)
            ->get();

        return inertia('Welcome', [
            'products' => $products,
            'features' => $features,
            'testimonials' => $testimonials,
            'faqs' => $faqs,
            'heroes' => $heroes,
            'brands' => $brands,
            'posts' => $posts
        ]);
    }
}
