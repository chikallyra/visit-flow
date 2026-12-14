<?php

namespace Tests\Feature;

use App\Models\Activities;
use App\Models\Entities;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FullApiTest extends TestCase
{
    use RefreshDatabase;

    private function createEntity(array $overrides = []): Entities
    {
        return Entities::create(array_merge([
            'name'    => 'PT Maju Bersama',
            'type'    => 'Enterprise',
            'region'  => 'Bandung',
            'segment' => 'B2B',
        ], $overrides));
    }

    public function test_user_can_login()
    {
        $user = User::factory()->create([
            'email'    => 'sales@example.com',
            'password' => 'password123',
        ]);

        $response = $this->post('/login', [
            'email'    => 'sales@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect();
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_with_wrong_credentials()
    {
        User::factory()->create([
            'email'    => 'sales@example.com',
            'password' => 'password123',
        ]);

        $response = $this->post('/login', [
            'email'    => 'sales@example.com',
            'password' => 'salah-password',
        ]);

        $response->assertRedirect();
        $this->assertGuest();
    }

    public function test_guest_cannot_access_protected_endpoints()
    {
        $this->getJson('/api/activities')->assertUnauthorized();
        $this->postJson('/api/activities', [])->assertUnauthorized();
        $this->patchJson('/api/activities/1', ['status' => 'VISITED'])->assertUnauthorized();
        $this->getJson('/api/entities')->assertUnauthorized();
    }

    public function test_authenticated_user_can_get_entities()
    {
        $user = User::factory()->create();
        $this->createEntity(['name' => 'Dinas Perhubungan', 'segment' => 'B2G']);

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/entities')
            ->assertOk();
    }

    public function test_authenticated_user_can_create_activity_and_sales()
    {
        $user = User::factory()->create();

        $entity = $this->createEntity([
            'name'    => 'Dinas Kominfo',
            'type'    => 'Government',
            'region'  => 'Bandung',
            'segment' => 'B2G',
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/activities', [
                'entity_id'  => $entity->id,
                'segment'    => 'B2G',
                'date'       => '2026-12-20',
                'sales_name' => 'Rizky Pratama',
            ]);

        $response->assertCreated()
            ->assertJsonPath('data.entity_id', $entity->id)
            ->assertJsonPath('data.segment', 'B2G')
            ->assertJsonPath('data.visit_date', '2026-12-20');

        $this->assertDatabaseHas('sales', [
            'name' => 'Rizky Pratama',
        ]);

        $this->assertDatabaseHas('activities', [
            'entity_id'  => $entity->id,
            'segment'    => 'B2G',
            'visit_date' => '2026-12-20',
        ]);
    }

    public function test_authenticated_user_can_list_and_filter_activities()
    {
        $user = User::factory()->create();

        $entityA = $this->createEntity(['name' => 'Pemkot Bandung', 'segment' => 'B2G']);
        $entityB = $this->createEntity(['name' => 'PT Sinar Jaya', 'segment' => 'B2B']);

        Activities::create([
            'entity_id'  => $entityA->id,
            'segment'    => 'B2G',
            'status'     => 'NOT_VISITED',
            'visit_date' => '2026-12-10',
        ]);

        Activities::create([
            'entity_id'  => $entityB->id,
            'segment'    => 'B2B',
            'status'     => 'VISITED',
            'visit_date' => '2026-12-15',
        ]);

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/activities?search=Pemkot&segment=B2G&status=NOT_VISITED&from=2026-12-01&to=2026-12-12')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.entity.name', 'Pemkot Bandung');
    }

    public function test_authenticated_user_can_update_activity_status()
    {
        $user = User::factory()->create();
        $entity = $this->createEntity();

        $activity = Activities::create([
            'entity_id'  => $entity->id,
            'segment'    => 'B2B',
            'status'     => 'NOT_VISITED',
            'visit_date' => '2026-12-14',
        ]);

        $this->actingAs($user, 'sanctum')
            ->patchJson("/api/activities/{$activity->id}", [
                'status' => 'VISITED',
            ])
            ->assertOk()
            ->assertJsonPath('data.id', $activity->id)
            ->assertJsonPath('data.status', 'VISITED');

        $this->assertDatabaseHas('activities', [
            'id'     => $activity->id,
            'status' => 'VISITED',
        ]);
    }

    public function test_update_fails_with_invalid_status()
    {
        $user = User::factory()->create();
        $entity = $this->createEntity();

        $activity = Activities::create([
            'entity_id'  => $entity->id,
            'segment'    => 'B2B',
            'status'     => 'NOT_VISITED',
            'visit_date' => '2026-12-14',
        ]);

        $this->actingAs($user, 'sanctum')
            ->patchJson("/api/activities/{$activity->id}", [
                'status' => 'DONE',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['status']);
    }
}
