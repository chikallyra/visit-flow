<?php

namespace Database\Seeders;

use App\Models\Entities;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EntitiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $entities = [

            // B2G - Government / Institutions
            [
                'name' => 'Kantor Layanan Melati',
                'type' => 'Instansi',
                'segment' => 'B2G',
                'region' => 'Bandung',
            ],
            [
                'name' => 'Dinas Pendidikan Kota Bandung',
                'type' => 'Instansi',
                'segment' => 'B2G',
                'region' => 'Bandung',
            ],
            [
                'name' => 'Dinas Kesehatan Kabupaten Sumedang',
                'type' => 'Instansi',
                'segment' => 'B2G',
                'region' => 'Sumedang',
            ],
            [
                'name' => 'Badan Pengelola Keuangan Daerah',
                'type' => 'Instansi',
                'segment' => 'B2G',
                'region' => 'Jakarta',
            ],
            [
                'name' => 'Kantor Kecamatan Coblong',
                'type' => 'Instansi',
                'segment' => 'B2G',
                'region' => 'Bandung',
            ],
            [
                'name' => 'Dinas Komunikasi dan Informatika',
                'type' => 'Instansi',
                'segment' => 'B2G',
                'region' => 'Garut',
            ],
            [
                'name' => 'Badan Perencanaan Daerah',
                'type' => 'Instansi',
                'segment' => 'B2G',
                'region' => 'Cimahi',
            ],
            [
                'name' => 'Kantor Pelayanan Pajak Pratama',
                'type' => 'Instansi',
                'segment' => 'B2G',
                'region' => 'Jakarta',
            ],
            [
                'name' => 'Dinas Perhubungan Kota Bandung',
                'type' => 'Instansi',
                'segment' => 'B2G',
                'region' => 'Bandung',
            ],
            [
                'name' => 'RSUD Cibabat',
                'type' => 'Instansi',
                'segment' => 'B2G',
                'region' => 'Cimahi',
            ],

            // B2B - Business / Companies
            [
                'name' => 'Toko Sinar Jaya',
                'type' => 'Perusahaan',
                'segment' => 'B2B',
                'region' => 'Jakarta',
            ],
            [
                'name' => 'PT Maju Bersama',
                'type' => 'Perusahaan',
                'segment' => 'B2B',
                'region' => 'Bandung',
            ],
            [
                'name' => 'CV Berkah Abadi',
                'type' => 'Perusahaan',
                'segment' => 'B2B',
                'region' => 'Sumedang',
            ],
            [
                'name' => 'PT Teknologi Nusantara',
                'type' => 'Perusahaan',
                'segment' => 'B2B',
                'region' => 'Jakarta',
            ],
            [
                'name' => 'PT Global Solusi Digital',
                'type' => 'Perusahaan',
                'segment' => 'B2B',
                'region' => 'Bandung',
            ],
            [
                'name' => 'CV Mitra Sejahtera',
                'type' => 'Perusahaan',
                'segment' => 'B2B',
                'region' => 'Garut',
            ],
            [
                'name' => 'PT Cipta Karya Mandiri',
                'type' => 'Perusahaan',
                'segment' => 'B2B',
                'region' => 'Cimahi',
            ],
            [
                'name' => 'PT Sentosa Logistik',
                'type' => 'Perusahaan',
                'segment' => 'B2B',
                'region' => 'Jakarta',
            ],
            [
                'name' => 'CV Digital Kreatif',
                'type' => 'Perusahaan',
                'segment' => 'B2B',
                'region' => 'Bandung',
            ],
            [
                'name' => 'PT Sumber Makmur',
                'type' => 'Perusahaan',
                'segment' => 'B2B',
                'region' => 'Sumedang',
            ],
        ];

        foreach($entities as $entity){
            Entities::updateOrCreate([
                'name' => $entity['name'],
                'type' => $entity['type'],
                'segment' => $entity['segment'],
                'region' => $entity['region'],
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}
