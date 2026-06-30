<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CriterionSeeder extends Seeder
{
    public function run(): void
    {
        $criteria = [
            ['id' => 1, 'name' => 'Bentuk Dasar Kuku', 'type' => 'karakteristik'],
            ['id' => 2, 'name' => 'Kondisi/Kesehatan Kuku', 'type' => 'karakteristik'],
            ['id' => 3, 'name' => 'Panjang Kuku', 'type' => 'karakteristik'],
            ['id' => 4, 'name' => 'Tema/Gaya', 'type' => 'preferensi'],
            ['id' => 5, 'name' => 'Acara (Occasion)', 'type' => 'preferensi'],
            ['id' => 6, 'name' => 'Tone Warna Kulit', 'type' => 'preferensi'],
        ];

        foreach ($criteria as $criterion) {
            \App\Models\Criterion::create($criterion);
        }
    }
}
