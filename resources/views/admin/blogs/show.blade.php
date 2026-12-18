@extends('admin.layout.master')

@section('title', 'Blog Details')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-accent btn-sm"><i class="bi bi-arrow-left me-1"></i> Back</a>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn btn-accent btn-sm"><i class="bi bi-pencil me-1"></i> Edit</a>
            <a href="{{ route('blog.single', $blog) }}" target="_blank" class="btn btn-outline-accent btn-sm"><i class="bi bi-box-arrow-up-right me-1"></i> View on Site</a>
        </div>
    </div>

    <div class="blog-view-header">
        <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
            <span class="blog-category">{{ $blog->category?->name }}</span>
            <span class="status-badge {{ $blog->status }}">{{ ucfirst($blog->status) }}</span>
        </div>
        <h4 class="fw-bold mb-2">{{ $blog->title }}</h4>
        <p class="text-muted-custom mb-0">{{ $blog->excerpt }}</p>
        <div class="blog-view-meta">
            <span><i class="bi bi-person"></i> {{ $blog->author?->name }}</span>
            <span><i class="bi bi-calendar3"></i> {{ $blog->created_at->format('F d, Y') }}</span>
            <span><i class="bi bi-eye"></i> {{ number_format($blog->views) }} views</span>
            <span><i class="bi bi-clock"></i> {{ $blog->readingTime() }} min read</span>
        </div>
    </div>

    @if ($blog->image)
        <img src="{{ $blog->image }}" class="blog-view-cover" alt="{{ $blog->title }}">
    @endif

    <div class="data-table-wrapper p-4 blog-view-content">
        {!! $blog->content !!}
        <div class="mt-4">
            @foreach ($blog->tagsArray() as $tag)
                <span class="tag">#{{ $tag }}</span>
            @endforeach
        </div>
    </div>

    <div class="data-table-wrapper mt-4">
        <div class="table-header"><h5>Comments ({{ $blog->comments_count }})</h5><span class="text-muted-custom">{{ $comments->total() }} total</span></div>
        <div class="p-3">
            @forelse ($comments as $comment)
                <div class="admin-comment-item">
                    <img src="{{ $comment->user?->avatarUrl() ?? 'https://ui-avatars.com/api/?name=Reader&background=7c3aed&color=fff&size=96' }}" alt="{{ $comment->user?->name ?? 'Deleted user' }}">
                    <div class="admin-comment-body">
                        <div class="admin-comment-author">{{ $comment->user?->name ?? 'Deleted user' }}</div>
                        <div class="admin-comment-date">{{ $comment->created_at?->diffForHumans() ?? '' }}</div>
                        <div class="admin-comment-text">{{ $comment->body }}</div>
                    </div>
                </div>
            @empty
                <p class="text-center text-muted-custom py-4 mb-0">No comments on this blog yet.</p>
            @endforelse
        </div>
        <div class="p-3 d-flex justify-content-center">{{ $comments->links() }}</div>
    </div>
@endsection
