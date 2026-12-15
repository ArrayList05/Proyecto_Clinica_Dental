<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_and_list_users(): void
    {
        $this->actingAs(User::factory()->create([
            'role' => 'admin',
        ]));

        $response = $this->postJson('/api/users', [
            'name' => 'Dra. Rivas',
            'email' => 'rivas@example.com',
            'password' => 'secure-pass-123',
            'password_confirmation' => 'secure-pass-123',
            'role' => 'professional',
        ]);

        $response->assertCreated()
            ->assertJsonPath('user.name', 'Dra. Rivas')
            ->assertJsonPath('user.role', 'professional')
            ->assertJsonMissingPath('user.password');

        $this->assertDatabaseHas('users', [
            'email' => 'rivas@example.com',
            'role' => 'professional',
        ]);
        $this->assertTrue(Hash::check('secure-pass-123', User::where('email', 'rivas@example.com')->value('password')));

        $this->getJson('/api/users')
            ->assertOk()
            ->assertJsonFragment([
                'email' => 'rivas@example.com',
                'role' => 'professional',
            ]);

        $this->postJson('/api/logout')->assertOk();

        $this->postJson('/api/login', [
            'email' => 'rivas@example.com',
            'password' => 'secure-pass-123',
        ])
            ->assertOk()
            ->assertJsonPath('user.role', 'professional');
    }

    public function test_non_admin_users_cannot_manage_user_accounts(): void
    {
        $this->actingAs(User::factory()->create([
            'role' => 'reception',
        ]));

        $this->getJson('/api/users')->assertForbidden();

        $this->postJson('/api/users', [])->assertForbidden();
    }
}
