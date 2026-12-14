<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_get_activities()
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/activities')
            ->assertOk()
            ->assertJsonStructure(['data']);
    }

    public function test_guest_cannot_access_activities()
    {
        $this->getJson('/api/activities')
            ->assertUnauthorized();
    }

    public function test_activity_requires_entity_id()
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/activities', [
                'segment' => 'B2G',
                'visitDate' => '2026-03-15',
            ])
            ->assertUnprocessable();
    }
}
