<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IdorProtectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_object_records_cannot_be_read_or_modified_through_identifier_routes(): void
    {
        $this->actingAs(User::factory()->create([
            'role' => 'reception',
        ]));

        foreach (['/citas/1', '/pacientes/1', '/api/users/1', '/api/branches/1'] as $path) {
            $this->getJson($path)->assertNotFound();
            $this->putJson($path, [])->assertNotFound();
            $this->patchJson($path, [])->assertNotFound();
            $this->deleteJson($path)->assertNotFound();
        }
    }
}
