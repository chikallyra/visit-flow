<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class ActivitiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $entities = DB::table('entities')->get();
        $salesPeople = DB::table('sales')->pluck('id')->toArray();

        if ($entities->isEmpty() || empty($salesPeople)) {
            $this->command->warn(
                'Entities or Sales data not found. Run their seeders first.'
            );

            return;
        }

        $faker = \Faker\Factory::create('id_ID');

        foreach (range(1, 60) as $i) {

            $entity = $entities[($i - 1) % $entities->count()];

            // Spread dates across the previous and next 30 days.
            $daysOffset = $faker->numberBetween(-30, 30);

            $visitDate = Carbon::today()->addDays($daysOffset);

            // Future visits cannot already be completed.
            if ($visitDate->isFuture()) {
                $status = 'NOT_VISITED';
            } else {
                // Keep completed and pending visits balanced.
                $status = $i % 3 === 0
                    ? 'NOT_VISITED'
                    : 'VISITED';
            }

            $salesId = $faker->boolean(90)
                ? $faker->randomElement($salesPeople)
                : null;

            DB::table('activities')->updateOrInsert(
                [
                    'entity_id' => $entity->id,
                    'visit_date' => $visitDate->toDateString(),
                ],
                [
                    'sales_id' => $salesId,
                    'segment' => $entity->segment,
                    'status' => $status,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
    }
}
}
