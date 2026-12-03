<?php

namespace Database\Seeders;

use App\Models\Wisata;
use Illuminate\Database\Seeder;

class WisataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Wisata::count() > 0) {
            return;
        }

        $data = [
            [
                'kota' => 'SEMARANG',
                'landmark' => 'LAWANG SEWU',
                'tarif' => '20000',
            ],
            [
                'kota' => 'YOGYAKARTA',
                'landmark' => 'PRAMBANAN',
                'tarif' => '35000',
            ],
            [
                'kota' => 'MAGELANG',
                'landmark' => 'BOROBUDUR',
                'tarif' => '45000',
            ],
            [
                'kota' => 'SURAKARTA',
                'landmark' => 'PGS',
                'tarif' => 'GRATIS',
            ],
        ];

        foreach ($data as $item) {
            Wisata::create($item);
        }
    }
}
