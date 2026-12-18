@extends('website.layout.master')

@section('title', 'All Blogs - BlogFlow')

@section('content')
    <section class="section" style="padding-top:8rem">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">All Blogs</h2>
                <p class="section-subtitle mb-0">Explore our latest articles and stories</p>
            </div>

            <form method="GET" action="{{ route('blog.index') }}" class="row g-3 mb-4">
                <div class="col-md-5">
                    <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control" placeholder="Search blogs..." style="border:2px solid var(--border);border-radius:var(--radius-sm);background:var(--bg-card);color:var(--text-primary)">
                </div>
                <div class="col-md-3">
                    <select name="category" class="form-select" data-auto-submit style="border:2px solid var(--border);border-radius:var(--radius-sm);background:var(--bg-card);color:var(--text-primary)">
                        <option value="">All Categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}" @selected(($filters['category'] ?? '') === $category->slug)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="sort" class="form-select" data-auto-submit style="border:2px solid var(--border);border-radius:var(--radius-sm);background:var(--bg-card);color:var(--text-primary)">
                        <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>Newest First</option>
                        <option value="oldest" @selected(($filters['sort'] ?? '') === 'oldest')>Oldest First</option>
                        <option value="popular" @selected(($filters['sort'] ?? '') === 'popular')>Most Popular</option>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button class="btn btn-accent" type="submit"><i class="bi bi-funnel me-1"></i> Filter</button>
                </div>
            </form>

            <div class="row g-4" id="blogs-grid">
                @forelse ($blogs as $blog)
                    @include('website.partials.blog-card', ['blog' => $blog])
                @empty
                    <div class="col-12" id="no-results">
                        <div class="text-center py-5">
                            <i class="bi bi-search" style="font-size:3rem;color:var(--text-muted)"></i>
                            <h4 class="mt-3">No blogs found</h4>
                            <p class="text-muted-custom">Try a different search term or filter</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="d-flex justify-content-center mt-4" id="pagination-container">
                {{ $blogs->links() }}
            </div>
        </div>
    </section>
@endsection
