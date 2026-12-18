<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WebsiteController extends Controller
{
    public function index(): View
    {
        $blogs = Blog::published()
            ->with(['category', 'author'])
            ->latest('published_at')
            ->take(6)
            ->get();

        $stats = [
            'blogs' => Blog::published()->count(),
            'views' => (int) Blog::published()->sum('views'),
            'categories' => Category::where('is_active', true)->count(),
            'readers' => User::count(),
        ];

        return view('website.index', [
            'blogs' => $blogs,
            'categories' => Category::where('is_active', true)->withCount('publishedBlogs')->get(),
            'stats' => $stats,
        ]);
    }

    public function blog(Request $request): View
    {
        $query = Blog::published()->with(['category', 'author']);

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($categoryQuery) => $categoryQuery->where('slug', $request->string('category')));
        }

        if ($request->filled('q')) {
            $term = $request->string('q')->toString();
            $query->where(function ($inner) use ($term) {
                $inner->where('title', 'like', "%{$term}%")
                    ->orWhere('excerpt', 'like', "%{$term}%")
                    ->orWhere('tags', 'like', "%{$term}%");
            });
        }

        match ($request->string('sort')->toString()) {
            'oldest' => $query->oldest('published_at'),
            'popular' => $query->orderByDesc('views'),
            default => $query->latest('published_at'),
        };

        return view('website.blog', [
            'blogs' => $query->paginate(9)->withQueryString(),
            'categories' => Category::where('is_active', true)->withCount('publishedBlogs')->get(),
            'filters' => $request->only(['category', 'q', 'sort']),
        ]);
    }

    public function category(Request $request, Category $category): View
    {
        $request->merge(['category' => $category->slug]);

        return $this->blog($request);
    }

    public function single(Blog $blog): View
    {
        $blog->increment('views');
        $blog->load(['category', 'author'])->loadCount('likes');
        $user = Auth::user();
        $userId = $user?->getAuthIdentifier();
        $isLiked = $userId !== null && $blog->likes()->whereKey($userId)->exists();

        return view('website.single', [
            'blog' => $blog,
            'comments' => $blog->comments()->with('user')->latest()->paginate(10),
            'isLiked' => $isLiked,
            'related' => Blog::published()
                ->where('category_id', $blog->category_id)
                ->whereKeyNot($blog->id)
                ->with(['category', 'author'])
                ->latest('published_at')
                ->take(3)
                ->get(),
        ]);
    }

    public function about(): View
    {
        return view('website.about', [
            'stats' => [
                'blogs' => Blog::published()->count(),
                'views' => (int) Blog::published()->sum('views'),
                'authors' => Blog::published()->distinct('user_id')->count('user_id'),
                'readers' => User::count(),
                'likes' => (int) \Illuminate\Support\Facades\DB::table('blog_likes')->count(),
            ],
            'authors' => User::query()
                ->whereHas('blogs', fn ($query) => $query->published())
                ->withCount(['blogs as blogs_count' => fn ($query) => $query->published()])
                ->orderByDesc('blogs_count')
                ->take(6)
                ->get(),
        ]);
    }

    public function contact(): View
    {
        return view('website.contact');
    }

    public function search(Request $request): JsonResponse
    {
        $term = $request->string('q')->trim()->toString();

        if (mb_strlen($term) < 2) {
            return response()->json([]);
        }

        $blogs = Blog::published()
            ->where(function ($query) use ($term) {
                $query->where('title', 'like', "%{$term}%")
                    ->orWhere('excerpt', 'like', "%{$term}%")
                    ->orWhere('tags', 'like', "%{$term}%")
                    ->orWhereHas('category', fn ($categoryQuery) => $categoryQuery->where('name', 'like', "%{$term}%"));
            })
            ->with('category')
            ->latest('published_at')
            ->limit(8)
            ->get()
            ->map(fn ($blog) => [
                'slug' => $blog->slug,
                'title' => $blog->title,
                'category' => $blog->category?->name ?? 'Uncategorized',
                'published_at' => $blog->published_at?->format('M d, Y') ?? '',
            ]);

        return response()->json($blogs);
    }
}
