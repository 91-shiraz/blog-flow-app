<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_contact_message_is_saved(): void
    {
        $this->post('/contact', [
            'name' => 'A Reader',
            'email' => 'reader@example.com',
            'subject' => 'General Inquiry',
            'message' => 'I have a question.',
        ])->assertRedirect()->assertSessionHas('contact_status');

        $this->assertDatabaseHas('contact_messages', ['email' => 'reader@example.com']);
    }

    public function test_newsletter_subscription_is_saved_once(): void
    {
        $this->post('/newsletter', ['email' => 'READER@example.com'])->assertRedirect();
        $this->post('/newsletter', ['email' => 'reader@example.com'])->assertRedirect();

        $this->assertDatabaseCount('newsletter_subscribers', 1);
        $this->assertDatabaseHas('newsletter_subscribers', ['email' => 'reader@example.com']);
    }
}
