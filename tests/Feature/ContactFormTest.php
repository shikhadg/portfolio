<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_submission_is_persisted(): void
    {
        $response = $this->post('/contact', [
            'name'    => 'Recruiter Jane',
            'email'   => 'jane@example.com',
            'subject' => 'Interview',
            'message' => 'We would like to talk to you.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('contact_messages', [
            'email'   => 'jane@example.com',
            'is_read' => false,
        ]);
    }

    public function test_submission_requires_name_email_and_message(): void
    {
        $this->post('/contact', [])
            ->assertSessionHasErrors(['name', 'email', 'message']);

        $this->assertSame(0, ContactMessage::count());
    }

    public function test_email_must_be_valid(): void
    {
        $this->post('/contact', [
            'name'    => 'Bad Email',
            'email'   => 'not-an-email',
            'message' => 'Hello there.',
        ])->assertSessionHasErrors('email');
    }
}
