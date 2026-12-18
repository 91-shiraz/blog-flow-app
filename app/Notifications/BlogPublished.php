<?php

namespace App\Notifications;

use App\Models\Blog;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BlogPublished extends Notification
{
    use Queueable;

    public function __construct(public Blog $blog) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'event' => 'blog_published',
            'blog_id' => $this->blog->id,
            'blog_title' => $this->blog->title,
        ];
    }
}
