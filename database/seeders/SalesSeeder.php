<?php

namespace Database\Seeders;

use App\Models\Sales;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SalesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $names = [
            'Chikal Lucia Na',
            'Lyra Arylya',
            'Saeni Putri',
            'Dinda Maharani',
            'Fajar Ramadhan',
            'Gilang Saputra',
            'Intan Permata',
        ];

        foreach($names as $name){
            Sales::updateOrCreate([
                'name' => $name,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}
