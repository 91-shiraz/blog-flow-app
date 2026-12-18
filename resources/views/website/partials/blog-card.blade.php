<div class="col-md-6 col-lg-4">
    <a href="{{ route('blog.single', $blog) }}" class="text-decoration-none">
        <div class="blog-card h-100">
            <div class="card-img-wrapper">
                <img src="{{ $blog->image ?: 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?w=800&h=400&fit=crop' }}" class="card-img-top" alt="{{ $blog->title }}" loading="lazy">
                <span class="card-category">{{ $blog->category?->name ?? 'Uncategorized' }}</span>
            </div>
            <div class="card-body d-flex flex-column">
                <h5 class="card-title">{{ $blog->title }}</h5>
                <p class="card-text">{{ $blog->excerpt }}</p>
                <div class="card-meta mt-auto">
                    <div class="author">
                        <img src="{{ $blog->author?->avatarUrl() }}" alt="{{ $blog->author?->name }}">
                        <span>{{ $blog->author?->name }}</span>
                    </div>
                    <span>{{ $blog->published_at?->format('M d, Y') }}</span>
                </div>
            </div>
        </div>
    </a>
</div>
