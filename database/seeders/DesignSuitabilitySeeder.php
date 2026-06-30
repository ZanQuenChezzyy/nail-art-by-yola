<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DesignSuitabilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $designs = \App\Models\NailArtDesign::all();
        $subCriteria = \App\Models\SubCriterion::all();

        foreach ($designs as $design) {
            foreach ($subCriteria as $subCriterion) {
                // Random suitability score 1 to 9
                \App\Models\DesignSuitability::create([
                    'nail_art_design_id' => $design->id,
                    'sub_criterion_id' => $subCriterion->id,
                    'suitability_score' => rand(1, 9),
                ]);
            }
        }
    }
}
