<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubCriterionSeeder extends Seeder
{
    public function run(): void
    {
        $subCriteria = [
            // Bentuk Dasar Kuku
            ['criterion_id' => 1, 'name' => 'Oval'],
            ['criterion_id' => 1, 'name' => 'Square'],
            ['criterion_id' => 1, 'name' => 'Almond'],
            ['criterion_id' => 1, 'name' => 'Round'],
            ['criterion_id' => 1, 'name' => 'Stiletto'],
            
            // Kondisi/Kesehatan Kuku
            ['criterion_id' => 2, 'name' => 'Sehat & Kuat'],
            ['criterion_id' => 2, 'name' => 'Rapuh/Mudah Patah'],
            ['criterion_id' => 2, 'name' => 'Kering/Mengelupas'],
            
            // Panjang Kuku
            ['criterion_id' => 3, 'name' => 'Pendek'],
            ['criterion_id' => 3, 'name' => 'Sedang'],
            ['criterion_id' => 3, 'name' => 'Panjang'],
            
            // Tema/Gaya
            ['criterion_id' => 4, 'name' => 'Minimalist/Elegant'],
            ['criterion_id' => 4, 'name' => 'Glamour/Bling'],
            ['criterion_id' => 4, 'name' => 'Cute/Kawaii'],
            ['criterion_id' => 4, 'name' => 'Edgy/Gothic'],
            ['criterion_id' => 4, 'name' => 'Abstract/Artistic'],
            
            // Acara (Occasion)
            ['criterion_id' => 5, 'name' => 'Pernikahan (Wedding)'],
            ['criterion_id' => 5, 'name' => 'Pesta/Formal'],
            ['criterion_id' => 5, 'name' => 'Kasual/Sehari-hari'],
            ['criterion_id' => 5, 'name' => 'Liburan/Holiday'],
            
            // Tone Warna Kulit
            ['criterion_id' => 6, 'name' => 'Fair/Light (Putih)'],
            ['criterion_id' => 6, 'name' => 'Medium/Olive (Kuning Langsat)'],
            ['criterion_id' => 6, 'name' => 'Dark/Deep (Sawo Matang/Gelap)'],
        ];

        foreach ($subCriteria as $sc) {
            \App\Models\SubCriterion::create($sc);
        }
    }
}
