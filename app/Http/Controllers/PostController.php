<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    // ─── Admin Area ───────────────────────────────────────
    
    public function index()
    {
        return Inertia::render('Admin/Posts', [
            'posts' => Post::with('category', 'user')->latest()->get()
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/PostForm', [
            'categories' => Category::all()
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:posts,slug',
            'image' => 'nullable|image|max:2048',
            'content' => 'required',
            'excerpt' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        $data['user_id'] = Auth::id();

        if ($data['is_published'] && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        Post::create($data);

        return redirect()->route('admin.posts')->with('success', 'Berita berhasil diterbitkan.');
    }

    public function edit(Post $post)
    {
        return Inertia::render('Admin/PostForm', [
            'post' => $post,
            'categories' => Category::all()
        ]);
    }

    public function update(Request $request, Post $post)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:posts,slug,' . $post->id,
            'image' => 'nullable|image|max:2048',
            'content' => 'required',
            'excerpt' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
        ]);

        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        if ($data['is_published'] && empty($post->published_at) && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        $post->update($data);

        return redirect()->route('admin.posts')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Post $post)
    {
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }
        $post->delete();

        return redirect()->back()->with('success', 'Berita berhasil dihapus.');
    }

    public function duplicate(Post $post)
    {
        $newPost = $post->replicate();
        $newPost->title = $post->title . ' (Copy)';
        $newPost->slug = Str::slug($newPost->title) . '-' . uniqid();
        $newPost->is_published = false;
        $newPost->published_at = null;
        $newPost->save();

        return redirect()->back()->with('success', 'Berita berhasil dicopy.');
    }

    // ─── Frontend ───────────────────────────────────────

    public function listing()
    {
        return Inertia::render('Posts/Index', [
            'posts' => Post::with('category', 'user')
                ->where('is_published', true)
                ->where('published_at', '<=', now())
                ->latest('published_at')
                ->paginate(9)
        ]);
    }

    public function show($slug)
    {
        $post = Post::with('category', 'user')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return Inertia::render('Posts/Show', [
            'post' => $post
        ]);
    }
}
