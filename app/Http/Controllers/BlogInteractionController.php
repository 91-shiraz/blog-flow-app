<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Notifications\BlogCommented;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BlogInteractionController extends Controller
{
    public function toggleLike(Request $request, Blog $blog): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        $liked = $blog->likes()->whereKey($user->getKey())->exists();

        if ($liked) {
            $blog->likes()->detach($user->getKey());
            $liked = false;
        } else {
            $blog->likes()->attach($user->getKey());
            $liked = true;
        }

        $likesCount = $blog->likes()->count();

        if ($request->expectsJson()) {
            return response()->json(['liked' => $liked, 'likes_count' => $likesCount]);
        }

        return back()->with('status', $liked ? 'Blog liked.' : 'Like removed.');
    }

    public function storeComment(Request $request, Blog $blog): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $comment = $blog->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $data['body'],
        ]);

        $blog->author?->notify(new BlogCommented($comment, $blog));

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Comment posted.',
                'comment' => $comment->load('user'),
            ], 201);
        }

        return back()->with('status', 'Comment posted.');
    }
}
