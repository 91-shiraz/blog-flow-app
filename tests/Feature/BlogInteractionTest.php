<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class BlogInteractionTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_users_can_comment_and_toggle_blog_likes(): void
    {
        $user = User::factory()->create();
        $blog = $this->createPublishedBlog();

        $this->actingAs($user)
            ->postJson(route('blog.comments.store', $blog), ['body' => 'Helpful article.'])
            ->assertCreated()
            ->assertJsonPath('comment.body', 'Helpful article.');

        $this->assertDatabaseHas('comments', [
            'blog_id' => $blog->id,
            'user_id' => $user->id,
            'body' => 'Helpful article.',
        ]);
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $blog->user_id,
        ]);

        $this->postJson(route('blog.likes.toggle', $blog))
            ->assertOk()
            ->assertJson(['liked' => true, 'likes_count' => 1]);

        $this->postJson(route('blog.likes.toggle', $blog))
            ->assertOk()
            ->assertJson(['liked' => false, 'likes_count' => 0]);
    }

    public function test_guests_must_sign_in_to_comment_or_like(): void
    {
        $blog = $this->createPublishedBlog();

        $this->post(route('blog.comments.store', $blog), ['body' => 'A comment'])
            ->assertRedirect(route('login'));
        $this->post(route('blog.likes.toggle', $blog))
            ->assertRedirect(route('login'));
    }

    public function test_only_admins_can_open_the_admin_dashboard(): void
    {
        $user = User::factory()->create();
        Role::findOrCreate('admin', 'web');
        Role::findOrCreate('user', 'web');
        $user->assignRole('user');

        $this->actingAs($user)->get('/admin')->assertForbidden();

        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $this->actingAs($admin)->get('/admin')->assertOk();
    }

    public function test_registration_always_assigns_the_user_role(): void
    {
        $this->post('/register', [
            'name' => 'New Member',
            'email' => 'member@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ])->assertRedirect('/');

        $user = User::where('email', 'member@example.com')->firstOrFail();
        $this->assertTrue($user->hasRole('user'));
        $this->assertFalse($user->hasRole('admin'));
    }

    private function createPublishedBlog(): Blog
    {
        $category = Category::create([
            'name' => 'Technology',
            'slug' => 'technology',
            'is_active' => true,
        ]);

        $author = User::factory()->create();

        return Blog::create([
            'title' => 'Test blog',
            'slug' => 'test-blog',
            'excerpt' => 'Test excerpt',
            'content' => '<p>Test content</p>',
            'category_id' => $category->id,
            'user_id' => $author->id,
            'status' => 'published',
            'published_at' => now(),
        ]);
    }
}
