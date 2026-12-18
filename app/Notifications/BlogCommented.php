<?php

namespace App\Notifications;

use App\Models\Blog;
use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BlogCommented extends Notification
{
    use Queueable;

    public function __construct(
        public Comment $comment,
        public Blog $blog,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'event' => 'blog_commented',
            'comment_id' => $this->comment->id,
            'blog_id' => $this->blog->id,
            'blog_title' => $this->blog->title,
            'commenter_name' => $this->comment->user?->name ?? 'A reader',
            'comment_excerpt' => str($this->comment->body)->limit(120)->toString(),
        ];
    }
}
