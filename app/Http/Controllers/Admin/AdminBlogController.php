<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Category;
use App\Notifications\BlogPublished;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminBlogController extends Controller
{
    public function index(Request $request): View
    {
        $query = Blog::with(['category', 'author']);

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('q')) {
            $term = $request->string('q')->toString();
            $query->where(function ($inner) use ($term) {
                $inner->where('title', 'like', "%{$term}%")
                    ->orWhere('excerpt', 'like', "%{$term}%");
            });
        }

        return view('admin.blogs.index', [
            'blogs' => $query->latest()->paginate(10)->withQueryString(),
            'status' => $request->string('status')->toString(),
        ]);
    }

    public function show(Blog $blog): View
    {
        return view('admin.blogs.show', [
            'blog' => $blog->load(['category', 'author'])->loadCount(['comments', 'likes']),
            'comments' => $blog->comments()->with('user')->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.blogs.form', [
            'blog' => new Blog,
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateBlog($request);
        $data['user_id'] = $request->user()->id;
        $data['image'] = $this->resolveImage($request, $data['image'] ?? null);
        $data['slug'] = Str::slug($data['title']);
        $data['published_at'] = $data['status'] === 'published' ? now() : null;

        $blog = Blog::create($data);
        if ($blog->status === 'published') {
            $blog->author?->notify(new BlogPublished($blog));
        }

        return redirect()->route('admin.blogs.index')->with('status', 'Blog created successfully');
    }

    public function edit(Blog $blog): View
    {
        return view('admin.blogs.form', [
            'blog' => $blog,
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Blog $blog): RedirectResponse
    {
        $data = $this->validateBlog($request, $blog->id);
        $data['slug'] = Str::slug($data['title']);
        $data['image'] = $this->resolveImage($request, $data['image'] ?? $blog->image);

        if ($data['status'] === 'published' && ! $blog->published_at) {
            $data['published_at'] = now();
        }

        $wasPublished = $blog->status === 'published';
        $blog->update($data);
        if (! $wasPublished && $blog->status === 'published') {
            $blog->author?->notify(new BlogPublished($blog));
        }

        return redirect()->route('admin.blogs.index')->with('status', 'Blog updated successfully');
    }

    public function destroy(Blog $blog): RedirectResponse
    {
        $blog->delete();

        return redirect()->route('admin.blogs.index')->with('status', 'Blog deleted successfully');
    }

    private function validateBlog(Request $request, ?int $blogId = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['required', 'string', 'max:1000'],
            'content' => ['required', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'status' => ['required', 'in:draft,published,archived'],
            'image' => ['nullable', 'string', 'max:2048'],
            'image_file' => ['nullable', 'image', 'max:5120'],
            'tags' => ['nullable', 'string', 'max:255'],
        ]);
    }

    private function resolveImage(Request $request, ?string $fallback): ?string
    {
        if ($request->hasFile('image_file')) {
            return '/storage/'.$request->file('image_file')->store('blogs', 'public');
        }

        return $fallback;
    }
}
