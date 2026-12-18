@extends('admin.layout.master')

@section('title', 'Notifications')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-accent btn-sm"><i class="bi bi-arrow-left me-1"></i> Dashboard</a>
        @if ($unreadCount > 0)
            <form method="POST" action="{{ route('notifications.read-all') }}" data-mark-read-form>
                @csrf
                <button class="btn btn-accent btn-sm" type="submit"><i class="bi bi-check2-all me-1"></i> Mark all read</button>
            </form>
        @endif
    </div>

    <div class="data-table-wrapper">
        <div class="table-header"><h5><i class="bi bi-bell me-1"></i> All Notifications</h5><span class="text-muted-custom">{{ number_format($unreadCount) }} unread</span></div>
        @forelse ($notifications as $notification)
            @php
                $data = $notification->data;
                $isComment = ($data['event'] ?? '') === 'blog_commented';
                $icon = $isComment ? 'bi-chat-dots' : 'bi-file-text';
                $color = $isComment ? 'orange' : 'blue';
            @endphp
            <div class="notif-list-item {{ $notification->read_at ? '' : 'unread' }}">
                <div class="notif-list-icon {{ $color }}"><i class="bi {{ $icon }}"></i></div>
                <div class="flex-grow-1">
                    @if ($isComment)
                        <div class="notif-list-text"><strong>{{ $data['commenter_name'] ?? 'A reader' }}</strong> commented on <strong>{{ $data['blog_title'] ?? 'your blog' }}</strong><br>{{ $data['comment_excerpt'] ?? '' }}</div>
                    @else
                        <div class="notif-list-text">Your blog <strong>{{ $data['blog_title'] ?? 'Untitled blog' }}</strong> was published.</div>
                    @endif
                    <div class="notif-list-time">{{ $notification->created_at?->diffForHumans() ?? '' }}</div>
                </div>
                @if (! $notification->read_at) <div class="unread-dot"></div> @endif
            </div>
        @empty
            <div class="dashboard-empty"><i class="bi bi-bell-slash"></i><strong>You’re all caught up</strong><span>New blog and reader activity will appear here.</span></div>
        @endforelse
        <div class="p-3 d-flex justify-content-center">{{ $notifications->links() }}</div>
    </div>
@endsection
