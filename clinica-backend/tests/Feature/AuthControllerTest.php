<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_log_in_and_log_out(): void
    {
        $user = User::factory()->create([
            'name' => 'Recepción',
            'email' => 'recepcion@example.com',
            'password' => 'secure-password',
        ]);

        $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'secure-password',
        ])
            ->assertOk()
            ->assertJsonPath('user.name', 'Recepción')
            ->assertJsonPath('user.email', 'recepcion@example.com')
            ->assertJsonMissingPath('user.password');

        $this->getJson('/api/user')
            ->assertOk()
            ->assertJsonPath('user.email', 'recepcion@example.com');

        $this->getJson('/api/session')
            ->assertOk()
            ->assertJsonPath('authenticated', true);

        $this->postJson('/api/logout')
            ->assertOk();

        $this->getJson('/api/user')
            ->assertUnauthorized();

        $this->getJson('/api/session')
            ->assertOk()
            ->assertJsonPath('authenticated', false);
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        $this->postJson('/api/login', [
            'email' => 'unknown@example.com',
            'password' => 'wrong-password',
        ])
            ->assertUnprocessable()
            ->assertJsonPath('message', 'El correo o la contraseña no son correctos.');
    }

    public function test_guests_cannot_access_the_app_api(): void
    {
        $this->getJson('/api/session')
            ->assertOk()
            ->assertJsonPath('authenticated', false);

        $this->getJson('/api/user', [
            'Origin' => 'http://127.0.0.1:5500',
        ])
            ->assertUnauthorized()
            ->assertHeader('Access-Control-Allow-Origin', 'http://127.0.0.1:5500')
            ->assertHeader('Access-Control-Allow-Credentials', 'true');

        $this->postJson('/citas', [])->assertUnauthorized();
    }
}
