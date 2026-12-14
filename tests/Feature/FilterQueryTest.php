<?php

namespace Tests\Feature;

use App\Models\Activities;
use App\Models\Entities;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FilterQueryTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_search_activities_by_entity_name()
    {
        $user = User::factory()->create();

        $entityAlpha = Entities::create([
            'name' => 'Kementerian Komunikasi',
            'type' => 'Government',
            'region' => 'Jakarta',
            'segment' => 'B2G',
        ]);

        $entityBeta = Entities::create([
            'name' => 'PT Maju Jaya',
            'type' => 'Enterprise',
            'region' => 'Bandung',
            'segment' => 'B2B',
        ]);

        Activities::create([
            'entity_id' => $entityAlpha->id,
            'segment' => 'B2G',
            'status' => 'NOT_VISITED',
            'visit_date' => '2026-03-10',
        ]);

        Activities::create([
            'entity_id' => $entityBeta->id,
            'segment' => 'B2B',
            'status' => 'VISITED',
            'visit_date' => '2026-03-12',
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/activities?search=Komunikasi');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.entity.name', 'Kementerian Komunikasi');
    }

    public function test_can_filter_activities_by_segment_and_status()
    {
        $user = User::factory()->create();

        $entity = Entities::create([
            'name' => 'Dinas Kesehatan',
            'type' => 'Government',
            'region' => 'Bandung',
            'segment' => 'B2G',
        ]);

        Activities::create([
            'entity_id' => $entity->id,
            'segment' => 'B2G',
            'status' => 'VISITED',
            'visit_date' => '2026-03-05',
        ]);

        Activities::create([
            'entity_id' => $entity->id,
            'segment' => 'B2G',
            'status' => 'NOT_VISITED',
            'visit_date' => '2026-03-06',
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/activities?segment=B2G&status=VISITED');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.segment', 'B2G')
            ->assertJsonPath('data.0.status', 'VISITED');
    }

    public function test_can_filter_activities_by_date_range()
    {
        $user = User::factory()->create();

        $entity = Entities::create([
            'name' => 'RSUD Hasan Sadikin',
            'type' => 'Hospital',
            'region' => 'Bandung',
            'segment' => 'B2G',
        ]);

        Activities::create([
            'entity_id' => $entity->id,
            'segment' => 'B2G',
            'status' => 'NOT_VISITED',
            'visit_date' => '2026-03-01',
        ]);

        Activities::create([
            'entity_id' => $entity->id,
            'segment' => 'B2G',
            'status' => 'VISITED',
            'visit_date' => '2026-03-15',
        ]);

        Activities::create([
            'entity_id' => $entity->id,
            'segment' => 'B2G',
            'status' => 'NOT_VISITED',
            'visit_date' => '2026-03-30',
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/activities?from=2026-03-10&to=2026-03-20');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.visit_date', '2026-03-15');
    }
}
