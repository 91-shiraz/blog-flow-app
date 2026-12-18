<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Comment;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $blogs = Blog::with(['category', 'author'])->withCount(['comments', 'likes'])->latest('updated_at')->take(5)->get();
        $today = CarbonImmutable::today();
        $weekStart = $today->subDays(6);
        $dailyBlogCounts = Blog::query()
            ->whereBetween('created_at', [$weekStart->startOfDay(), $today->endOfDay()])
            ->get(['created_at'])
            ->countBy(fn ($blog) => $blog->created_at->format('Y-m-d'));

        $activityDays = collect(range(6, 0))->map(fn (int $daysAgo) => $today->subDays($daysAgo));
        $recentComments = Comment::with(['user', 'blog'])->latest()->take(5)->get();

        $categoryCounts = Category::withCount('blogs')->orderBy('name')->pluck('blogs_count', 'name');

        return view('admin.dashboard', [
            'stats' => [
                'blogs' => Blog::count(),
                'published' => Blog::published()->count(),
                'drafts' => Blog::where('status', 'draft')->count(),
                'views' => (int) Blog::sum('views'),
                'categories' => Category::count(),
                'authors' => Blog::distinct('user_id')->count('user_id'),
                'users' => User::count(),
                'comments' => Comment::count(),
                'likes' => (int) \Illuminate\Support\Facades\DB::table('blog_likes')->count(),
            ],
            'blogs' => $blogs,
            'recentComments' => $recentComments,
            'categoryLabels' => $categoryCounts->keys()->values()->all(),
            'categoryData' => $categoryCounts->values()->all(),
            'activityLabels' => $activityDays->map(fn (CarbonImmutable $day) => $day->format('D'))->all(),
            'activityData' => $activityDays->map(fn (CarbonImmutable $day) => (int) $dailyBlogCounts->get($day->format('Y-m-d'), 0))->all(),
        ]);
    }
}
