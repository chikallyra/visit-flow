<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SanctumProtectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_request_is_rejected_with_401()
    {
        $this->getJson('/api/activities')
            ->assertUnauthorized(); // 401

        $this->postJson('/api/activities', [])
            ->assertUnauthorized(); // 401

        $this->patchJson('/api/activities/1', ['status' => 'VISITED'])
            ->assertUnauthorized(); // 401
    }

    public function test_invalid_bearer_token_is_rejected_with_401()
    {
        $this->withToken('token-ngawur-atau-palsu')
            ->getJson('/api/activities')
            ->assertUnauthorized(); // 401
    }

    public function test_valid_sanctum_token_can_access_protected_endpoint()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $this->withToken($token)
            ->getJson('/api/activities')
            ->assertOk();
    }
}
