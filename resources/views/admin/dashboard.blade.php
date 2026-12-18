@extends('admin.layout.master')

@section('title', 'Dashboard')

@section('content')
    <section class="dashboard-welcome mb-4">
        <div>
            <span class="dashboard-eyebrow">CONTENT OVERVIEW</span>
            <h2>Welcome back, {{ auth()->user()->name }}</h2>
            <p>Here’s what’s happening across your BlogFlow platform.</p>
        </div>
        <a href="{{ route('admin.blogs.create') }}" class="btn btn-accent"><i class="bi bi-plus-lg me-2"></i>Create a blog</a>
    </section>

    <div class="row g-3 mb-4 dashboard-metrics">
        <div class="col-sm-6 col-xl-3"><article class="dashboard-metric"><div class="metric-top"><span class="metric-icon purple"><i class="bi bi-file-earmark-text"></i></span><span class="metric-caption">Content</span></div><div class="metric-value">{{ number_format($stats['blogs']) }}</div><div class="metric-label">Total blogs <span>{{ number_format($stats['published']) }} published</span></div></article></div>
        <div class="col-sm-6 col-xl-3"><article class="dashboard-metric"><div class="metric-top"><span class="metric-icon cyan"><i class="bi bi-eye"></i></span><span class="metric-caption">Reach</span></div><div class="metric-value">{{ number_format($stats['views']) }}</div><div class="metric-label">Total views <span>Across all posts</span></div></article></div>
        <div class="col-sm-6 col-xl-3"><article class="dashboard-metric"><div class="metric-top"><span class="metric-icon amber"><i class="bi bi-people"></i></span><span class="metric-caption">Community</span></div><div class="metric-value">{{ number_format($stats['users']) }}</div><div class="metric-label">Registered users <span>{{ number_format($stats['authors']) }} contributing authors</span></div></article></div>
        <div class="col-sm-6 col-xl-3"><article class="dashboard-metric"><div class="metric-top"><span class="metric-icon rose"><i class="bi bi-chat-heart"></i></span><span class="metric-caption">Engagement</span></div><div class="metric-value">{{ number_format($stats['comments'] + $stats['likes']) }}</div><div class="metric-label">Interactions <span>{{ number_format($stats['comments']) }} comments · {{ number_format($stats['likes']) }} likes</span></div></article></div>
    </div>
    <div class="dashboard-quick-stats mb-4"><span><i class="bi bi-pencil-square"></i> <strong>{{ number_format($stats['drafts']) }}</strong> drafts</span><span><i class="bi bi-folder2"></i> <strong>{{ number_format($stats['categories']) }}</strong> categories</span><span><i class="bi bi-person-check"></i> <strong>{{ number_format($stats['authors']) }}</strong> published authors</span></div>

    <div class="row g-4 mb-4">
        <div class="col-xl-8">
            <section class="dashboard-panel h-100">
                <div class="dashboard-panel-heading"><div><span class="dashboard-eyebrow">LAST 7 DAYS</span><h5>Publishing activity</h5></div><span class="panel-icon"><i class="bi bi-graph-up-arrow"></i></span></div>
                @if (array_sum($activityData) > 0)
                    <div class="dashboard-chart"><canvas id="activityChart" aria-label="Blogs created per day over the last seven days"></canvas></div>
                @else
                    <div class="dashboard-empty"><i class="bi bi-bar-chart-line"></i><strong>No publishing activity yet</strong><span>New blog posts will appear here as they are created.</span></div>
                @endif
            </section>
        </div>
        <div class="col-xl-4">
            <section class="dashboard-panel h-100">
                <div class="dashboard-panel-heading"><div><span class="dashboard-eyebrow">CONTENT MIX</span><h5>Blogs by category</h5></div><span class="panel-icon"><i class="bi bi-pie-chart"></i></span></div>
                @if (array_sum($categoryData) > 0)
                    <div class="dashboard-category-chart"><canvas id="categoryChart" aria-label="Blog counts by category"></canvas></div>
                @else
                    <div class="dashboard-empty"><i class="bi bi-folder2-open"></i><strong>No categories in use</strong><span>Create a category and assign it to a blog to see the breakdown.</span></div>
                @endif
            </section>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <section class="dashboard-panel h-100">
                <div class="dashboard-panel-heading"><div><span class="dashboard-eyebrow">CONTENT</span><h5>Recently updated blogs</h5></div><a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-accent btn-sm">View all <i class="bi bi-arrow-right ms-1"></i></a></div>
                <div class="table-responsive">
                    <table class="data-table dashboard-table">
                        <thead><tr><th>Blog</th><th>Category</th><th>Status</th><th>Engagement</th><th></th></tr></thead>
                        <tbody>
                            @forelse ($blogs as $blog)
                                <tr>
                                    <td><div class="blog-title-cell"><img src="{{ $blog->image ?: 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?w=120&h=120&fit=crop' }}" alt="" loading="lazy"><div><div class="title">{{ $blog->title }}</div><div class="excerpt">{{ $blog->updated_at?->diffForHumans() ?? 'Recently' }}</div></div></div></td>
                                    <td><span class="tag" style="margin:0">{{ $blog->category?->name ?? 'Uncategorized' }}</span></td>
                                    <td><span class="status-badge {{ $blog->status }}">{{ ucfirst($blog->status) }}</span></td>
                                    <td><span class="dashboard-engagement"><i class="bi bi-eye"></i> {{ number_format($blog->views) }}</span><span class="dashboard-engagement ms-2"><i class="bi bi-chat"></i> {{ number_format($blog->comments_count) }}</span><span class="dashboard-engagement ms-2"><i class="bi bi-heart"></i> {{ number_format($blog->likes_count) }}</span></td>
                                    <td><a href="{{ route('admin.blogs.edit', $blog) }}" class="action-btn" title="Edit blog" aria-label="Edit {{ $blog->title }}"><i class="bi bi-arrow-up-right"></i></a></td>
                                </tr>
                            @empty
                                <tr><td colspan="5"><div class="dashboard-empty compact"><i class="bi bi-file-earmark-plus"></i><strong>No blogs yet</strong><span>Create your first post to get started.</span><a href="{{ route('admin.blogs.create') }}" class="btn btn-accent btn-sm mt-2">Create a blog</a></div></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
        <div class="col-xl-4">
            <section class="dashboard-panel h-100">
                <div class="dashboard-panel-heading"><div><span class="dashboard-eyebrow">COMMUNITY</span><h5>Recent comments</h5></div><span class="panel-icon"><i class="bi bi-chat-square-text"></i></span></div>
                <div class="dashboard-comment-list">
                    @forelse ($recentComments as $comment)
                        <article class="dashboard-comment">
                            <img src="{{ $comment->user?->avatarUrl() ?? 'https://ui-avatars.com/api/?name=Reader&background=7c3aed&color=fff&size=96' }}" alt="{{ $comment->user?->name ?? 'Deleted user' }}" loading="lazy">
                            <div><div class="dashboard-comment-meta"><strong>{{ $comment->user?->name ?? 'Deleted user' }}</strong><time>{{ $comment->created_at?->diffForHumans() ?? '' }}</time></div><p>{{ \Illuminate\Support\Str::limit($comment->body, 100) }}</p><a href="{{ $comment->blog ? route('admin.blogs.show', $comment->blog) : route('admin.blogs.index') }}">{{ $comment->blog?->title ?? 'Blog removed' }} <i class="bi bi-arrow-up-right"></i></a></div>
                        </article>
                    @empty
                        <div class="dashboard-empty compact"><i class="bi bi-chat-dots"></i><strong>No comments yet</strong><span>Reader comments will show here.</span></div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
@endsection

@section('additional_css')
    <style>
        .dashboard-welcome{display:flex;align-items:center;justify-content:space-between;gap:1.5rem;padding:1.75rem 2rem;border:1px solid var(--border);border-radius:1.25rem;background:linear-gradient(115deg,var(--bg-card),var(--accent-light));}
        .dashboard-welcome h2{font-size:clamp(1.35rem,2vw,1.8rem);font-weight:750;margin:.35rem 0;letter-spacing:-.04em;color:var(--text-primary)}
        .dashboard-welcome p{margin:0;color:var(--text-secondary)}
        .dashboard-eyebrow{display:block;color:var(--accent);font-weight:750;font-size:.68rem;letter-spacing:.13em}
        .dashboard-metric,.dashboard-panel{height:100%;padding:1.35rem;background:var(--bg-card);border:1px solid var(--border);border-radius:1rem;box-shadow:0 5px 22px rgba(24,22,55,.035)}
        .dashboard-quick-stats{display:flex;flex-wrap:wrap;gap:.65rem 1.25rem;padding:.85rem 1rem;border:1px solid var(--border);border-radius:.85rem;background:var(--bg-card);color:var(--text-secondary);font-size:.78rem}.dashboard-quick-stats span{display:inline-flex;align-items:center;gap:.4rem}.dashboard-quick-stats i{color:var(--accent)}.dashboard-quick-stats strong{color:var(--text-primary)}
        .dashboard-metric{transition:transform .2s ease,box-shadow .2s ease}.dashboard-metric:hover{transform:translateY(-3px);box-shadow:var(--shadow-md)}
        .metric-top,.dashboard-panel-heading{display:flex;align-items:center;justify-content:space-between;gap:.8rem}
        .metric-icon,.panel-icon{width:42px;height:42px;border-radius:13px;display:grid;place-items:center;font-size:1.05rem}
        .metric-icon.purple{background:rgba(124,58,237,.12);color:#7c3aed}.metric-icon.cyan{background:rgba(6,182,212,.12);color:#0891b2}.metric-icon.amber{background:rgba(245,158,11,.14);color:#d97706}.metric-icon.rose{background:rgba(244,63,94,.12);color:#e11d48}
        .metric-caption{font-size:.76rem;font-weight:650;color:var(--text-muted)}.metric-value{font-size:1.9rem;font-weight:780;letter-spacing:-.05em;color:var(--text-primary);margin-top:1rem;line-height:1.1}.metric-label{display:flex;flex-direction:column;gap:.15rem;margin-top:.4rem;font-size:.86rem;font-weight:650;color:var(--text-primary)}.metric-label span{font-size:.74rem;font-weight:450;color:var(--text-muted)}
        .dashboard-panel-heading{margin-bottom:1.1rem}.dashboard-panel-heading h5{font-weight:720;font-size:1rem;margin:.25rem 0 0;color:var(--text-primary)}.panel-icon{background:var(--bg-secondary);color:var(--accent)}
        .dashboard-chart{height:270px;position:relative}.dashboard-category-chart{height:270px;position:relative}
        .dashboard-empty{min-height:240px;padding:2rem 1.5rem;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;gap:.45rem;color:var(--text-muted)}.dashboard-empty>i{font-size:1.8rem;color:var(--accent);margin-bottom:.25rem}.dashboard-empty strong{color:var(--text-primary);font-size:.9rem}.dashboard-empty span{max-width:280px;font-size:.8rem}.dashboard-empty.compact{min-height:190px;padding:1.5rem}
        .dashboard-table{margin:0}.dashboard-table thead th{white-space:nowrap}.dashboard-table td{vertical-align:middle}.dashboard-table .blog-title-cell img{width:46px;height:42px;object-fit:cover;border-radius:10px}.dashboard-table .title{max-width:240px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.dashboard-engagement{white-space:nowrap;font-size:.76rem;color:var(--text-secondary)}.dashboard-engagement i{color:var(--text-muted)}
        .dashboard-comment-list{display:flex;flex-direction:column}.dashboard-comment{display:grid;grid-template-columns:38px 1fr;gap:.75rem;padding:.9rem 0;border-bottom:1px solid var(--border)}.dashboard-comment:last-child{border-bottom:0}.dashboard-comment>img{width:38px;height:38px;border-radius:50%;object-fit:cover}.dashboard-comment-meta{display:flex;justify-content:space-between;gap:.5rem;font-size:.78rem;color:var(--text-primary)}.dashboard-comment-meta time{white-space:nowrap;color:var(--text-muted);font-size:.7rem}.dashboard-comment p{font-size:.8rem;color:var(--text-secondary);margin:.35rem 0;line-height:1.5}.dashboard-comment a{font-size:.74rem;color:var(--accent);text-decoration:none;font-weight:600}.dashboard-comment a:hover{text-decoration:underline}
        @media(max-width:575.98px){.dashboard-welcome{align-items:flex-start;flex-direction:column;padding:1.25rem}.dashboard-metric{padding:1.1rem}.metric-value{font-size:1.65rem}.dashboard-panel{padding:1rem}.dashboard-chart,.dashboard-category-chart{height:230px}}
    </style>
@endsection

@section('additional_js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        const categoryLabels = @json($categoryLabels);
        const categoryData = @json($categoryData);
        const activityLabels = @json($activityLabels);
        const activityData = @json($activityData);
        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        const gridColor = isDark ? 'rgba(255,255,255,.08)' : 'rgba(0,0,0,.06)';
        const textColor = isDark ? '#a5a0c8' : '#6b7280';
        const chartColors = ['#7c3aed', '#06b6d4', '#f59e0b', '#10b981', '#ef4444', '#ec4899', '#3b82f6', '#14b8a6'];

        const activityCanvas = document.getElementById('activityChart');
        if (activityCanvas && window.Chart) {
            new Chart(activityCanvas, {
                type: 'bar',
                data: { labels: activityLabels, datasets: [{ label: 'Blogs created', data: activityData, backgroundColor: 'rgba(124,58,237,.78)', hoverBackgroundColor: '#06b6d4', borderRadius: 8, maxBarThickness: 34 }] },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: { legend: { display: false }, tooltip: { displayColors: false, padding: 10 } },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: textColor, font: { size: 11 } } },
                        y: { grid: { color: gridColor }, ticks: { color: textColor, precision: 0, font: { size: 11 } }, beginAtZero: true }
                    }
                }
            });
        }

        const categoryCanvas = document.getElementById('categoryChart');
        if (categoryCanvas && window.Chart) {
            new Chart(categoryCanvas, {
                type: 'doughnut',
                data: { labels: categoryLabels, datasets: [{ data: categoryData, backgroundColor: chartColors, borderWidth: 0, hoverOffset: 6 }] },
                options: {
                    responsive: true, maintainAspectRatio: false, cutout: '68%',
                    plugins: { legend: { position: 'bottom', labels: { color: textColor, padding: 14, usePointStyle: true, pointStyle: 'circle', font: { size: 11 } } } }
                }
            });
        }
    </script>
@endsection
