<footer class="footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand mb-3">BlogFlow</div>
                <p style="font-size:0.88rem;color:var(--text-secondary);line-height:1.7;margin-bottom:1rem">A modern blogging platform where creativity meets simplicity. Share your stories, inspire others, and grow your audience.</p>
                <div class="footer-social d-flex gap-2">
                    <a href="{{ route('about') }}" aria-label="About BlogFlow"><i class="bi bi-info-circle"></i></a>
                    <a href="{{ route('contact') }}" aria-label="Contact BlogFlow"><i class="bi bi-envelope"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6 col-6">
                <h6>Product</h6>
                <ul class="footer-links">
                    <li><a href="{{ route('blog.index') }}">Browse Blogs</a></li>
                    <li><a href="{{ route('register') }}">Write for Us</a></li>
                    <li><a href="{{ route('about') }}">About</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-6 col-6">
                <h6>Categories</h6>
                <ul class="footer-links">
                    @foreach ($footerCategories ?? \App\Models\Category::where('is_active', true)->take(4)->get() as $category)
                        <li><a href="{{ route('blog.category', $category) }}">{{ $category->name }}</a></li>
                    @endforeach
                    <li><a href="{{ route('blog.index') }}">View All</a></li>
                </ul>
            </div>
            <div class="col-lg-4 col-md-6">
                <h6>Stay Updated</h6>
                <p style="font-size:0.85rem;color:var(--text-secondary);margin-bottom:0.75rem">Get the latest blogs delivered to your inbox.</p>
                @if (session('newsletter_status'))<div class="alert alert-success py-2" role="status">{{ session('newsletter_status') }}</div>@endif
                <form class="d-flex gap-2 newsletter-form" method="POST" action="{{ route('newsletter.store') }}">
                    @csrf
                    <input type="email" name="email" class="form-control form-control-sm" value="{{ old('email') }}" placeholder="Your email" required style="border:2px solid var(--border);border-radius:var(--radius-sm);background:var(--bg-secondary);color:var(--text-primary);font-size:0.85rem">
                    <button class="btn btn-accent btn-sm" type="submit">Subscribe</button>
                </form>
            </div>
        </div>
        <div class="footer-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>Copyright &copy; {{ date('Y') }} BlogFlow. All Rights Reserved.</span>
            <div class="d-flex gap-3">
                <a href="{{ route('about') }}" style="font-size:0.82rem;color:var(--text-muted)">Privacy</a>
                <a href="{{ route('about') }}" style="font-size:0.82rem;color:var(--text-muted)">Terms</a>
                <a href="{{ route('about') }}" style="font-size:0.82rem;color:var(--text-muted)">Cookies</a>
            </div>
        </div>
    </div>
</footer>
