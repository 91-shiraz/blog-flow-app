<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('website.home') }}">BlogFlow</a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <i class="bi bi-list" style="font-size:1.5rem;color:var(--text-primary)"></i>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('website.home') ? 'active' : '' }}" href="{{ route('website.home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('blog.*', 'search') ? 'active' : '' }}" href="{{ route('blog.index') }}">Blogs</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <button class="nav-search-btn" title="Search (Ctrl+K)"><i class="bi bi-search"></i></button>
                <button class="theme-toggle" title="Toggle theme"><i class="bi bi-moon-fill"></i></button>

                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-accent btn-sm">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-accent btn-sm">Sign Up</a>
                @endguest

                @auth
                    <div class="nav-user-dropdown" style="position:relative">
                        <button class="nav-user-toggle" type="button" aria-expanded="false" aria-controls="nav-user-dropdown-menu" style="display:flex;align-items:center;gap:6px;background:none;border:2px solid var(--border);border-radius:50px;padding:4px 10px 4px 4px;cursor:pointer">
                            <img src="{{ auth()->user()->avatarUrl() }}" alt="{{ auth()->user()->name }}" style="width:30px;height:30px;border-radius:50%;object-fit:cover">
                            <span style="font-size:0.82rem;font-weight:600;color:var(--text-primary);max-width:80px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ auth()->user()->name }}</span>
                            <i class="bi bi-chevron-down" style="font-size:0.65rem;color:var(--text-muted)"></i>
                        </button>
                        <div class="nav-dropdown-menu" id="nav-user-dropdown-menu" style="position:absolute;right:0;top:calc(100% + 6px);min-width:190px;background:var(--bg-primary);border:1px solid var(--border);border-radius:var(--radius-md);box-shadow:var(--shadow-lg);z-index:1000;padding:.5rem 0;overflow:hidden">
                            <div style="padding:.75rem 1rem;border-bottom:1px solid var(--border)">
                                <div style="font-weight:700;font-size:.88rem;color:var(--text-primary)">{{ auth()->user()->name }}</div>
                                <div style="font-size:.78rem;color:var(--text-muted)">{{ auth()->user()->email }}</div>
                                <span class="badge text-bg-light mt-1">{{ ucfirst(auth()->user()->roleLabel()) }}</span>
                            </div>
                            @if(auth()->user()->hasRole('admin'))
                                <a href="{{ route('admin.dashboard') }}" style="display:flex;align-items:center;gap:8px;padding:.6rem 1rem;font-size:.85rem;color:var(--text-primary);text-decoration:none"><i class="bi bi-grid-1x2"></i> Dashboard</a>
                            @endif
                            <a href="{{ route('profile.edit') }}" style="display:flex;align-items:center;gap:8px;padding:.6rem 1rem;font-size:.85rem;color:var(--text-primary);text-decoration:none"><i class="bi bi-person-gear"></i> Profile</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" style="display:flex;align-items:center;gap:8px;padding:.6rem 1rem;font-size:.85rem;color:var(--accent);background:none;border:none;width:100%;text-align:left;cursor:pointer"><i class="bi bi-box-arrow-left"></i> Logout</button>
                            </form>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</nav>
