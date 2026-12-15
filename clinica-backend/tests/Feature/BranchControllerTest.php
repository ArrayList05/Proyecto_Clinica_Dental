<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BranchControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_and_list_branches(): void
    {
        $this->actingAs(User::factory()->create([
            'role' => 'admin',
        ]));

        $response = $this->postJson('/api/branches', [
            'name' => 'MI DIENTE FELIZ - Norte',
            'address' => 'Avenida Norte 123',
            'phone' => '9 1234 5678',
        ]);

        $response->assertCreated()
            ->assertJsonPath('branch.name', 'MI DIENTE FELIZ - Norte');

        $this->assertDatabaseHas('branches', [
            'name' => 'MI DIENTE FELIZ - Norte',
            'address' => 'Avenida Norte 123',
            'phone' => '9 1234 5678',
        ]);

        $this->getJson('/api/branches')
            ->assertOk()
            ->assertJsonFragment([
                'name' => 'MI DIENTE FELIZ - Norte',
            ]);
    }

    public function test_non_admin_users_cannot_manage_branches(): void
    {
        $this->actingAs(User::factory()->create([
            'role' => 'reception',
        ]));

        $this->getJson('/api/branches')->assertForbidden();

        $this->postJson('/api/branches', [
            'name' => 'Sucursal no autorizada',
            'address' => 'Dirección',
            'phone' => '123',
        ])->assertForbidden();
    }
}
