<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/admin/messages')->assertRedirect(route('admin.login'));
    }

    public function test_wrong_password_is_rejected(): void
    {
        $this->post('/admin/login', ['password' => 'wrong-password'])
            ->assertSessionHasErrors('password');

        $this->assertGuest();
        $this->get('/admin/messages')->assertRedirect(route('admin.login'));
    }

    public function test_correct_password_grants_access_to_dashboard(): void
    {
        ContactMessage::create([
            'name'    => 'Recruiter Jane',
            'email'   => 'jane@example.com',
            'message' => 'Hello!',
        ]);

        $this->post('/admin/login', ['password' => 'admin123'])
            ->assertRedirect(route('admin.messages'));

        $this->get('/admin/messages')
            ->assertOk()
            ->assertSee('Contact Messages')
            ->assertSee('Recruiter Jane');
    }

    public function test_admin_can_delete_a_message(): void
    {
        $message = ContactMessage::create([
            'name'    => 'Spam Bot',
            'email'   => 'spam@example.com',
            'message' => 'Buy now.',
        ]);

        // Authenticate first.
        $this->post('/admin/login', ['password' => 'admin123']);

        $this->delete(route('admin.messages.destroy', $message))
            ->assertRedirect();

        $this->assertDatabaseMissing('contact_messages', ['id' => $message->id]);
    }
}
