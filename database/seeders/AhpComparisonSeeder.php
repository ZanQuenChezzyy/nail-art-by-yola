<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AhpComparisonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $criteriaIds = \App\Models\Criterion::pluck('id')->toArray();
        $count = count($criteriaIds);

        for ($i = 0; $i < $count; $i++) {
            for ($j = $i; $j < $count; $j++) {
                if ($i == $j) {
                    $value = 1; // compare to itself
                } else {
                    $value = rand(1, 9); // random comparison
                    // Randomly decide if it's 1/x or x
                    if (rand(0, 1)) {
                        $value = 1 / $value;
                    }
                }
                
                \App\Models\AhpComparison::create([
                    'criterion_id_1' => $criteriaIds[$i],
                    'criterion_id_2' => $criteriaIds[$j],
                    'value' => $value,
                ]);

                if ($i != $j) {
                    \App\Models\AhpComparison::create([
                        'criterion_id_1' => $criteriaIds[$j],
                        'criterion_id_2' => $criteriaIds[$i],
                        'value' => 1 / $value,
                    ]);
                }
            }
        }
    }
}
