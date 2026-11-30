<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class AuthenticatedSessionControllerTest extends TestCase
{
    public function test_active_user_with_valid_credentials_logs_in(): void
    {
        $user = User::factory()->admin()->create(['email' => 'admin@example.com']);

        $response = $this->post(route('login.authenticate'), [
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_inactive_user_with_valid_credentials_shows_disabled_message(): void
    {
        $user = User::factory()->admin()->inactive()->create(['email' => 'admin@example.com']);

        $response = $this->post(route('login.authenticate'), [
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors(['email' => 'Akun telah dinonaktifkan.']);
        $this->assertGuest();
        $this->assertDatabaseHas('users', ['id' => $user->id, 'is_active' => false]);
    }

    public function test_inactive_user_with_invalid_password_shows_generic_message(): void
    {
        User::factory()->admin()->inactive()->create(['email' => 'admin@example.com']);

        $response = $this->post(route('login.authenticate'), [
            'email' => 'admin@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors(['email' => 'Email atau password tidak sesuai.']);
        $this->assertGuest();
    }

    public function test_empty_password_shows_required_message_without_frontend_required(): void
    {
        User::factory()->admin()->create(['email' => 'admin@example.com']);

        // Server-side validation still rejects empty password even if frontend `required` is removed.
        $response = $this->post(route('login.authenticate'), [
            'email' => 'admin@example.com',
            'password' => '',
        ]);

        $response->assertSessionHasErrors(['password' => 'The password field is required.']);
        $this->assertGuest();

        // Login view renders the `password` error bag (parity with `@error('email')`).
        $bag = (new ViewErrorBag)
            ->put('default', new MessageBag(['password' => ['The password field is required.']]));
        $html = view('login', ['title' => 'Login'])->with('errors', $bag)->render();
        $this->assertStringContainsString('The password field is required.', $html);
    }
}
