<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NailArtDesignSeeder extends Seeder
{
    public function run(): void
    {
        $designs = [
            ['name' => 'Classic French Manicure', 'description' => 'Desain simpel dan elegan yang cocok untuk segala suasana.', 'is_active' => true],
            ['name' => 'Glitter Gradient', 'description' => 'Gradasi glitter yang mewah untuk acara pesta.', 'is_active' => true],
            ['name' => 'Pastel Floral', 'description' => 'Motif bunga dengan warna pastel yang lucu dan feminin.', 'is_active' => true],
            ['name' => 'Matte Black with Gold Accents', 'description' => 'Desain hitam matte dengan garis emas untuk kesan edgy dan elegan.', 'is_active' => true],
            ['name' => 'Nude Minimalist Lines', 'description' => 'Warna dasar nude dengan garis minimalis.', 'is_active' => true],
            ['name' => '3D Gemstone Bridal', 'description' => 'Desain kuku 3D dengan batu permata yang sangat mewah, khusus untuk pernikahan.', 'is_active' => true],
            ['name' => 'Neon Summer Vibes', 'description' => 'Warna neon terang yang cocok untuk liburan musim panas.', 'is_active' => true],
        ];

        foreach ($designs as $design) {
            \App\Models\NailArtDesign::create($design);
        }
    }
}
