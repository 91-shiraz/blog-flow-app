<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - BlogFlow</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/dashboard.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/dashboard-modern.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/responsive.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/extensions.css') }}" rel="stylesheet">

    <script>
        try {
            document.documentElement.setAttribute('data-theme', localStorage.getItem('theme') || 'light');
        } catch (e) { }
    </script>

    @yield('additional_css')
</head>

<body>
    <div class="dashboard-wrapper">
        <div class="sidebar-overlay"></div>

        <aside class="sidebar">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-logo">BlogFlow</a>
            <div class="sidebar-section-title">Main</div>
            <ul class="sidebar-nav">
                <li><a href="{{ route('admin.dashboard') }}"
                        class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i
                            class="bi bi-grid-1x2"></i> Dashboard</a></li>
                <li><a href="{{ route('admin.categories.index') }}"
                        class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"><i
                            class="bi bi-folder"></i> Categories</a></li>
                <li><a href="{{ route('admin.blogs.index') }}"
                        class="{{ request()->routeIs('admin.blogs.*') ? 'active' : '' }}"><i
                            class="bi bi-file-text"></i> Blogs</a></li>
                <li><a href="{{ route('admin.notifications.index') }}"
                        class="{{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}"><i
                            class="bi bi-bell"></i> Notifications</a></li>
            </ul>
            <div class="sidebar-section-title">Account</div>
            <ul class="sidebar-nav">
                <li><a href="{{ route('profile.edit') }}"
                        class="{{ request()->routeIs('profile.*') ? 'active' : '' }}"><i class="bi bi-person-gear"></i>
                        Profile</a></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            style="display:flex;align-items:center;gap:.75rem;padding:.7rem 1rem;border-radius:var(--radius-sm);color:var(--text-secondary);font-weight:500;font-size:.9rem;width:100%;background:none;border:none;cursor:pointer"><i
                                class="bi bi-box-arrow-left" style="width:20px;text-align:center"></i> Logout</button>
                    </form>
                </li>
            </ul>
        </aside>

        <div class="main-content">
            <div class="topbar">
                <div class="topbar-left">
                    <button class="menu-toggle"><i class="bi bi-list"></i></button>
                    <h5 class="mb-0 fw-bold">@yield('title', 'Dashboard')</h5>
                </div>
                <div class="topbar-right">
                    <div class="search-box d-none d-md-block">
                        <i class="bi bi-search"></i>
                        <input type="text" id="table-search" placeholder="Search here...">
                    </div>

                    <div class="notification-dropdown">
                        @php($recentNotifications = auth()->user()->notifications()->latest()->take(5)->get())
                        @php($unreadNotificationsCount = auth()->user()->unreadNotifications()->count())
                        <button class="topbar-btn notif-toggle" title="Notifications"
                            aria-label="Notifications, {{ $unreadNotificationsCount }} unread"><i
                                class="bi bi-bell"></i>@if ($unreadNotificationsCount > 0)<span
                                class="badge">{{ $unreadNotificationsCount > 9 ? '9+' : $unreadNotificationsCount }}</span>@endif</button>
                        <div class="notification-dropdown-menu">
                            <div class="notif-header">
                                <h6>Notifications</h6>@if ($unreadNotificationsCount > 0)
                                    <form method="POST" action="{{ route('notifications.read-all') }}">@csrf<button
                                            class="btn btn-sm p-0" type="submit"
                                            style="color:var(--accent);font-size:.78rem;border:none;background:none">Mark
                                all read</button></form>@endif
                            </div>
                            <div class="notif-list">
                                @forelse ($recentNotifications as $notification)
                                    @php($notificationData = $notification->data)
                                    @php($isCommentNotification = ($notificationData['event'] ?? '') === 'blog_commented')
                                    <a class="notif-item {{ $notification->read_at ? '' : 'unread' }}" href="{{ route('admin.notifications.index') }}" style="text-decoration:none;color:inherit">
                                        <div class="notif-icon {{ $isCommentNotification ? 'orange' : 'blue' }}"><i class="bi {{ $isCommentNotification ? 'bi-chat-dots' : 'bi-file-text' }}"></i></div>
                                        <div>
                                            <div class="notif-text">
                                                @if ($isCommentNotification)
                                                    <strong>{{ $notificationData['commenter_name'] ?? 'A reader' }}</strong> commented on <strong>{{ $notificationData['blog_title'] ?? 'your blog' }}</strong>
                                                @else
                                                    Your blog <strong>{{ $notificationData['blog_title'] ?? 'Untitled blog' }}</strong> was published
                                                @endif
                                            </div>
                                            <div class="notif-time">{{ $notification->created_at?->diffForHumans() ?? '' }}</div>
                                        </div>
                                    </a>
                                @empty
                                <div class="notif-item">
                                    <div class="notif-icon blue"><i class="bi bi-check2-circle"></i></div>
                                    <div>
                                        <div class="notif-text">You’re all caught up.</div>
                                        <div class="notif-time">New activity will appear here.</div>
                                    </div>
                                </div>
                                @endforelse
                            </div>
                            <div class="notif-footer"><a href="{{ route('admin.notifications.index') }}"
                                    style="font-size:.82rem;font-weight:600;color:var(--accent)">View all
                                    notifications</a></div>
                        </div>
                    </div>

                    <button class="topbar-btn theme-toggle" title="Toggle theme"><i
                            class="bi bi-moon-fill"></i></button>

                    <div class="profile-dropdown">
                        <div class="user-profile" id="user-menu">
                            <img src="{{ auth()->user()->avatarUrl() }}" alt="User" class="user-avatar"
                                style="width:34px;height:34px;border-radius:50%">
                            <span class="user-name">{{ auth()->user()->name }}</span>
                        </div>
                        <div class="profile-dropdown-menu">
                            <div class="dropdown-header">
                                <img src="{{ auth()->user()->avatarUrl() }}" alt="User"
                                    style="width:40px;height:40px;border-radius:50%;margin-bottom:.4rem">
                                <div class="dropdown-user-name">{{ auth()->user()->name }}</div>
                                <div class="dropdown-user-email">{{ auth()->user()->email }}</div>
                                <span class="badge text-bg-light mt-1">{{ ucfirst(auth()->user()->roleLabel()) }}</span>
                            </div>
                            <a href="{{ route('profile.edit') }}"><i class="bi bi-person-gear"></i> Profile Settings</a>
                            <div class="dropdown-divider"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"><i class="bi bi-box-arrow-left"></i> Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dashboard-content">
                @if (session('status'))
                    <div class="alert alert-success alert-dismissible fade show mb-4"
                        style="border-radius:var(--radius-sm)">
                        {{ session('status') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show mb-4" style="border-radius:var(--radius-sm)">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/theme.js') }}"></script>
    <script src="{{ asset('assets/js/dashboard.js') }}"></script>
    <script>
        window.BlogFlowNotify = function (message, type = 'success') {
            const toast = document.createElement('div');
            toast.className = 'alert alert-' + (type === 'error' ? 'danger' : type) + ' alert-dismissible fade show position-fixed';
            toast.style.cssText = 'top:20px;right:20px;z-index:9999;min-width:280px;border-radius:var(--radius-sm)';
            toast.innerHTML = message + '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        };
    </script>
    @yield('additional_js')
</body>

</html>