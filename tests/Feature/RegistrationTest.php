<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_user_gets_user_role_even_if_admin_is_sent(): void
    {
        $this->withoutVite()->post('/register', [
            'name' => 'Тестовий Слухач', 'email' => 'new@eduportal.test',
            'password' => 'Secret123!', 'password_confirmation' => 'Secret123!',
            'role' => 'admin',
        ])->assertRedirect(route('home'));

        $user = User::where('email', 'new@eduportal.test')->firstOrFail();
        $this->assertSame('user', $user->fresh()->role);
        $this->assertTrue(Hash::check('Secret123!', $user->password));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_and_logout(): void
    {
        $user = User::factory()->create(['password' => Hash::make('Secret123!')]);
        $this->post('/login', ['email' => $user->email, 'password' => 'Secret123!'])
            ->assertRedirect(route('home'));
        $this->assertAuthenticated();
        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }
}
