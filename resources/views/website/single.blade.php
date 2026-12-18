@extends('website.layout.master')

@section('title', $blog->title.' - BlogFlow')

@section('content')
    <section class="blog-detail-hero">
        <div class="container">
            <div id="blog-header">
                <span class="blog-category">{{ $blog->category?->name ?? 'Uncategorized' }}</span>
                <h1>{{ $blog->title }}</h1>
                <div class="blog-meta">
                    <span><img src="{{ $blog->author?->avatarUrl() }}" alt="{{ $blog->author?->name }}"> {{ $blog->author?->name }}</span>
                    <span><i class="bi bi-calendar3 me-1"></i> {{ $blog->published_at?->format('F d, Y') }}</span>
                    <span><i class="bi bi-eye me-1"></i> {{ number_format($blog->views) }} views</span>
                    <span><i class="bi bi-clock me-1"></i> {{ $blog->readingTime() }} min read</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section" style="padding-top:0">
        <div class="container">
            <div class="blog-content mx-auto" style="max-width:780px">
                <img src="{{ $blog->image ?: 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?w=800&h=400&fit=crop' }}" class="img-fluid rounded mb-4" alt="{{ $blog->title }}" id="blog-cover">
                <div id="blog-content" class="blog-view-content">{!! $blog->content !!}</div>
                <div class="mt-4" id="blog-tags">
                    @foreach ($blog->tagsArray() as $tag)
                        <a href="{{ route('blog.index', ['q' => $tag]) }}" class="tag">#{{ $tag }}</a>
                    @endforeach
                </div>
                <div class="d-flex flex-wrap gap-2 mt-4 align-items-center">
                    <a href="{{ route('blog.index') }}" class="btn btn-outline-accent"><i class="bi bi-arrow-left me-1"></i> Back to Blogs</a>
                    <button class="action-btn" data-share title="Share"><i class="bi bi-share"></i></button>
                    @auth
                        <button class="action-btn" data-bookmark title="Bookmark locally on this device" aria-label="Bookmark on this device"><i class="bi bi-bookmark"></i></button>
                    @else
                        <a class="action-btn" href="{{ route('login') }}" title="Login to bookmark" aria-label="Login to bookmark"><i class="bi bi-bookmark"></i></a>
                    @endauth
                    @auth
                        <form method="POST" action="{{ route('blog.likes.toggle', $blog) }}" class="blog-like-form">
                            @csrf
                            <button type="submit" class="btn btn-outline-accent" data-like-button aria-pressed="{{ $isLiked ? 'true' : 'false' }}">
                                <i class="bi {{ $isLiked ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                                <span data-like-label>{{ $isLiked ? 'Liked' : 'Like' }}</span>
                                <span class="badge text-bg-light" data-like-count>{{ $blog->likes_count }}</span>
                            </button>
                        </form>
                    @else
                        <a class="btn btn-outline-accent" href="{{ route('login') }}"><i class="bi bi-heart me-1"></i> Like this blog</a>
                    @endauth
                </div>
            </div>

            <div class="blog-content mx-auto comments-section" style="max-width:780px">
                <h4><i class="bi bi-chat-dots me-2"></i> Comments <span class="comment-count" id="comment-count">{{ $comments->total() }}</span></h4>

                @guest
                    <p id="comment-login-msg">Please <a href="{{ route('login') }}">login</a> to leave a comment. <a href="{{ route('register') }}">Sign up</a> if you don't have an account.</p>
                @else
                    <form class="comment-form" id="comment-form" method="POST" action="{{ route('blog.comments.store', $blog) }}">
                        @csrf
                        <textarea class="form-control" id="comment-text" name="body" rows="3" maxlength="2000" placeholder="Share your thoughts on this blog..." required></textarea>
                        <button type="submit" class="btn btn-accent mt-2">Post Comment</button>
                    </form>
                @endguest

                <div id="comments-list">
                    @forelse ($comments as $comment)
                        <div class="comment-item">
                            <img src="{{ $comment->user?->avatarUrl() ?? 'https://ui-avatars.com/api/?name=Reader&background=7c3aed&color=fff&size=96' }}" alt="{{ $comment->user?->name ?? 'Reader' }}">
                            <div class="comment-body">
                                <div class="comment-author">{{ $comment->user?->name ?? 'Reader' }}</div>
                                <div class="comment-date">{{ $comment->created_at?->diffForHumans() ?? '' }}</div>
                                <div class="comment-text">{{ $comment->body }}</div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted-custom py-3" id="comments-empty">No comments yet. Be the first to share your thoughts.</p>
                    @endforelse
                </div>
                <div class="d-flex justify-content-center mt-3">{{ $comments->links() }}</div>
            </div>

            @if ($related->isNotEmpty())
                <div class="mt-5">
                    <h2 class="section-title mb-4">Related Blogs</h2>
                    <div class="row g-4" id="related-blogs">
                        @foreach ($related as $relatedBlog)
                            @include('website.partials.blog-card', ['blog' => $relatedBlog])
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection

@section('additional_js')
    <script>
        document.querySelector('[data-share]')?.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(window.location.href);
                window.BlogFlowNotify?.('Link copied!');
            } catch (e) {
                window.BlogFlowNotify?.('Unable to copy link', 'error');
            }
        });

        document.querySelector('[data-bookmark]')?.addEventListener('click', (event) => {
            const button = event.currentTarget;
            const bookmarks = new Set(JSON.parse(localStorage.getItem('blogflow.bookmarks') || '[]'));
            const slug = @json($blog->slug);
            if (bookmarks.has(slug)) {
                bookmarks.delete(slug);
                button.querySelector('i').className = 'bi bi-bookmark';
                window.BlogFlowNotify?.('Bookmark removed from this device.');
            } else {
                bookmarks.add(slug);
                button.querySelector('i').className = 'bi bi-bookmark-fill';
                window.BlogFlowNotify?.('Blog saved to bookmarks on this device.');
            }
            localStorage.setItem('blogflow.bookmarks', JSON.stringify([...bookmarks]));
        });
        const bookmarkButton = document.querySelector('[data-bookmark]');
        if (bookmarkButton && (JSON.parse(localStorage.getItem('blogflow.bookmarks') || '[]')).includes(@json($blog->slug))) {
            bookmarkButton.querySelector('i').className = 'bi bi-bookmark-fill';
        }

        document.getElementById('comment-form')?.addEventListener('submit', (event) => {
            event.preventDefault();
            const form = event.currentTarget;
            const text = document.getElementById('comment-text').value.trim();
            if (!text) return;

            fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            }).then(async (response) => {
                const data = await response.json();
                if (!response.ok) throw new Error(data.message || 'Unable to post comment.');
                window.BlogFlowNotify?.('Comment posted!');
                window.location.reload();
            }).catch((error) => window.BlogFlowNotify?.(error.message, 'error'));
        });

        document.querySelector('.blog-like-form')?.addEventListener('submit', (event) => {
            event.preventDefault();
            const form = event.currentTarget;
            fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            }).then(async (response) => {
                const data = await response.json();
                if (!response.ok) throw new Error(data.message || 'Unable to update like.');
                const button = form.querySelector('[data-like-button]');
                button.setAttribute('aria-pressed', String(data.liked));
                form.querySelector('[data-like-label]').textContent = data.liked ? 'Liked' : 'Like';
                form.querySelector('[data-like-count]').textContent = data.likes_count;
                button.querySelector('i').className = `bi ${data.liked ? 'bi-heart-fill' : 'bi-heart'}`;
            }).catch((error) => window.BlogFlowNotify?.(error.message, 'error'));
        });
    </script>
@endsection
