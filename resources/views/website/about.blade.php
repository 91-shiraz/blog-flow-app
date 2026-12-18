@extends('website.layout.master')

@section('title', 'About Us - BlogFlow')

@section('content')
    <section class="about-hero">
        <div class="container">
            <h1>About <span class="text-gradient">BlogFlow</span></h1>
            <p>We are on a mission to empower creators, writers, and thinkers to share their ideas with the world through beautiful, fast, and accessible publishing.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <h2 class="section-title">Our Story</h2>
                    <p class="section-subtitle">How it all started</p>
                    <p style="color:var(--text-secondary)">BlogFlow was born from a simple idea: blogging should be beautiful, fast, and accessible to everyone. We noticed that existing platforms were either too complex or too limiting, so we set out to build something different.</p>
                    <p style="color:var(--text-secondary)">BlogFlow brings writers and readers together around useful, thoughtfully published stories. Explore the content and community currently growing on the platform.</p>
                    <div class="row g-3 mt-4">
                        <div class="col-4 text-center"><div class="stat-num">{{ number_format($stats['authors']) }}</div><div class="stat-label">Published Authors</div></div>
                        <div class="col-4 text-center"><div class="stat-num">{{ number_format($stats['blogs']) }}</div><div class="stat-label">Articles Published</div></div>
                        <div class="col-4 text-center"><div class="stat-num">{{ number_format($stats['readers']) }}</div><div class="stat-label">Community Members</div></div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="feature-card text-start">
                        <i class="bi bi-quote feature-icon"></i>
                        <p class="mb-3" style="font-size:1.05rem;color:var(--text-primary);font-style:italic">{{ number_format($stats['views']) }} views across published stories, written by {{ number_format($stats['authors']) }} contributing authors.</p>
                        <h6 class="fw-bold mb-0">The BlogFlow Community</h6>
                        <small class="text-muted-custom">Live platform activity</small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section" style="background:var(--bg-secondary)">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Our Values</h2>
                <p class="section-subtitle mb-0">The principles that guide everything we build</p>
            </div>
            <div class="row g-4 about-values">
                @foreach ([['bi-lightning', 'Simplicity', 'We believe great tools should be simple. Every feature we build is designed to be intuitive and effortless to use.'], ['bi-patch-check', 'Quality', 'We never compromise on quality. From code to design, every detail is crafted with care and precision.'], ['bi-people', 'Community', 'BlogFlow is built by and for our community. We listen to feedback and build features that matter most.']] as $value)
                    <div class="col-md-4">
                        <div class="value-card h-100">
                            <div class="value-icon"><i class="bi {{ $value[0] }} text-gradient"></i></div>
                            <h5>{{ $value[1] }}</h5>
                            <p>{{ $value[2] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Meet the Team</h2>
                <p class="section-subtitle mb-0">The people behind BlogFlow</p>
            </div>
            <div class="row g-4">
                @forelse ($authors as $author)
                    <div class="col-md-4">
                        <div class="team-card h-100">
                            <img src="{{ $author->avatarUrl() }}" alt="{{ $author->name }}" loading="lazy">
                            <h5>{{ $author->name }}</h5>
                            <div class="team-role">Published author</div>
                            <p>{{ number_format($author->blogs_count) }} published {{ \Illuminate\Support\Str::plural('story', $author->blogs_count) }}</p>
                        </div>
                    </div>
                @empty
                    <div class="col-12"><p class="text-center text-muted-custom">Published authors will appear here as stories are shared.</p></div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
