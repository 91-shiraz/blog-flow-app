@extends('website.layout.master')

@section('title', 'BlogFlow - Modern Blogging Platform')

@section('content')
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <div class="hero-badges">
                            <span class="hero-badge v1"><i class="bi bi-lightning-charge-fill"></i> Fast & Modern</span>
                            <span class="hero-badge v2"><i class="bi bi-shield-check"></i> Secure</span>
                            <span class="hero-badge v3"><i class="bi bi-stars"></i> Free to Use</span>
                        </div>
                        <h1>Share Your Ideas With <span class="gradient-text">The World</span></h1>
                        <p>A modern blogging platform where creativity meets simplicity. Write, publish, and inspire millions of readers across the globe.</p>
                        <div class="d-flex gap-3 flex-wrap">
                            <a href="{{ route('blog.index') }}" class="btn btn-accent btn-lg">Explore Blogs <i class="bi bi-arrow-right ms-1"></i></a>
                            <a href="{{ route('register') }}" class="btn btn-outline-accent btn-lg">Start Writing</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    <div class="hero-visual">
                        <div class="hero-card-stack">
                            <div class="floating-card fc-1">
                                <div class="fc-icon purple"><i class="bi bi-pencil-square"></i></div>
                                <div class="fc-title">Write Beautiful Posts</div>
                                <div class="fc-desc">Craft compelling stories with ease</div>
                            </div>
                            <div class="floating-card fc-2">
                                <div class="fc-icon cyan"><i class="bi bi-graph-up-arrow"></i></div>
                                <div class="fc-title">Track Your Growth</div>
                                <div class="fc-desc">See real-time engagement stats</div>
                            </div>
                            <div class="floating-card fc-3">
                                <div class="fc-icon pink"><i class="bi bi-heart-fill"></i></div>
                                <div class="fc-title">{{ number_format($stats['views']) }} Blog Views</div>
                                <div class="fc-desc">Across our published stories</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section style="padding:0 0 2rem">
        <div class="container">
            <div class="stats-banner">
                <div class="stat-item"><div class="stat-num">{{ $stats['blogs'] }}</div><div class="stat-label">Published Blogs</div></div>
                <div class="stat-item"><div class="stat-num">{{ number_format($stats['readers']) }}</div><div class="stat-label">Community Members</div></div>
                <div class="stat-item"><div class="stat-num">{{ number_format($stats['views']) }}+</div><div class="stat-label">Total Views</div></div>
                <div class="stat-item"><div class="stat-num">{{ $stats['categories'] }}</div><div class="stat-label">Categories</div></div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Why Choose <span class="text-gradient">BlogFlow</span></h2>
                <p class="section-subtitle">Everything you need to create, manage, and share your content</p>
            </div>
            <div class="row g-4">
                @foreach ([['bi-pencil-square', 'Easy Writing', 'Clean, distraction-free editor that lets you focus on what matters most.'], ['bi-bar-chart-line', 'Analytics', 'Track your blog performance with detailed insights and metrics.'], ['bi-palette', 'Themes', 'Switch between light and dark themes for comfortable reading.'], ['bi-phone', 'Fully Responsive', 'Your blog looks stunning on every device and screen size.']] as $feature)
                    <div class="col-md-6 col-lg-3">
                        <div class="feature-card">
                            <div class="feature-icon"><i class="bi {{ $feature[0] }}"></i></div>
                            <h5>{{ $feature[1] }}</h5>
                            <p>{{ $feature[2] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section" style="background:var(--bg-secondary)">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h2 class="section-title mb-1">Latest Blogs</h2>
                    <p class="section-subtitle mb-0">Fresh perspectives and insights from our community</p>
                </div>
                <a href="{{ route('blog.index') }}" class="btn btn-outline-accent d-none d-md-inline-flex">View All <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
            <div class="row g-4">
                @forelse ($blogs as $blog)
                    @include('website.partials.blog-card', ['blog' => $blog])
                @empty
                    <div class="col-12"><div class="alert alert-info">No published blogs yet.</div></div>
                @endforelse
            </div>
            <div class="text-center mt-4 d-md-none">
                <a href="{{ route('blog.index') }}" class="btn btn-outline-accent">View All Blogs</a>
            </div>
        </div>
    </section>
@endsection
