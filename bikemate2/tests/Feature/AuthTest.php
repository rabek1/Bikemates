<?php
namespace Tests\Feature;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    public function test_user_can_register_with_hashed_password(): void
    {
        $this->post('/register', ['name' => 'Rahim', 'email' => 'rahim@test.local', 'password' => 'Secret123', 'password_confirmation' => 'Secret123'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $user = \App\Models\User::where('email', 'rahim@test.local')->first();
        $this->assertNotNull($user);
        $this->assertNotEquals('Secret123', $user->password);
        $this->assertTrue(Hash::check('Secret123', $user->password));
    }

    public function test_registration_rejects_duplicate_email_and_short_password(): void
    {
        $this->makeUser(['email' => 'dup@test.local']);
        $this->post('/register', ['name' => 'X', 'email' => 'dup@test.local', 'password' => 'short', 'password_confirmation' => 'short'])
            ->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest();
    }

    public function test_user_can_log_in_and_out(): void
    {
        $user = $this->makeUser(['email' => 'a@test.local', 'password' => 'Password1']);
        $this->post('/login', ['email' => 'a@test.local', 'password' => 'Password1'])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_wrong_password_is_rejected(): void
    {
        $this->makeUser(['email' => 'a@test.local']);
        $this->post('/login', ['email' => 'a@test.local', 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_suspended_user_cannot_log_in(): void
    {
        $this->makeUser(['email' => 's@test.local', 'status' => 'suspended']);
        $this->post('/login', ['email' => 's@test.local', 'password' => 'Password1'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_suspending_a_logged_in_user_signs_them_out_on_next_request(): void
    {
        $user = $this->makeUser();
        $this->actingAs($user);
        $user->update(['status' => 'suspended']);
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_dashboard_requires_login(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }
}
