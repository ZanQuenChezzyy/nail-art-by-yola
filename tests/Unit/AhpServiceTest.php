<?php

use App\Models\Criterion;
use App\Models\AhpComparison;
use App\Models\NailArtDesign;
use App\Models\SubCriterion;
use App\Models\DesignSuitability;
use App\Services\AhpService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(Tests\TestCase::class, RefreshDatabase::class);

it('calculates criteria weights correctly', function () {
    $c1 = Criterion::create(['name' => 'Skin Tone', 'type' => 'karakteristik']);
    $c2 = Criterion::create(['name' => 'Occasion', 'type' => 'preferensi']);
    $c3 = Criterion::create(['name' => 'Price', 'type' => 'preferensi']);

    // C1 is 2x more important than C2
    AhpComparison::create(['criterion_id_1' => $c1->id, 'criterion_id_2' => $c2->id, 'value' => 2]);
    AhpComparison::create(['criterion_id_1' => $c2->id, 'criterion_id_2' => $c1->id, 'value' => 1/2]);

    // C1 is 4x more important than C3
    AhpComparison::create(['criterion_id_1' => $c1->id, 'criterion_id_2' => $c3->id, 'value' => 4]);
    AhpComparison::create(['criterion_id_1' => $c3->id, 'criterion_id_2' => $c1->id, 'value' => 1/4]);

    // C2 is 2x more important than C3
    AhpComparison::create(['criterion_id_1' => $c2->id, 'criterion_id_2' => $c3->id, 'value' => 2]);
    AhpComparison::create(['criterion_id_1' => $c3->id, 'criterion_id_2' => $c2->id, 'value' => 1/2]);

    $service = new AhpService();
    $result = $service->calculateCriteriaWeights();

    expect($result['status'])->toBe('success')
        ->and($result['n'])->toBe(3)
        ->and($result['is_consistent'])->toBeTrue();

    // With this matrix, weights should be roughly:
    // C1 ~ 0.57, C2 ~ 0.28, C3 ~ 0.14
    expect($result['weights'][$c1->id])->toBeGreaterThan($result['weights'][$c2->id])
        ->and($result['weights'][$c2->id])->toBeGreaterThan($result['weights'][$c3->id]);
});

it('calculates design recommendations correctly', function () {
    $c1 = Criterion::create(['name' => 'Skin Tone', 'type' => 'karakteristik', 'weight' => 0.6]);
    $c2 = Criterion::create(['name' => 'Occasion', 'type' => 'preferensi', 'weight' => 0.4]);

    $sub1 = SubCriterion::create(['criterion_id' => $c1->id, 'name' => 'Warm']);
    $sub2 = SubCriterion::create(['criterion_id' => $c2->id, 'name' => 'Wedding']);

    $design1 = NailArtDesign::create(['name' => 'Warm Wedding Nails', 'is_active' => true]);
    $design2 = NailArtDesign::create(['name' => 'Cool Casual Nails', 'is_active' => true]);

    // Design 1 is highly suitable
    DesignSuitability::create(['nail_art_design_id' => $design1->id, 'sub_criterion_id' => $sub1->id, 'suitability_score' => 9]);
    DesignSuitability::create(['nail_art_design_id' => $design1->id, 'sub_criterion_id' => $sub2->id, 'suitability_score' => 8]);

    // Design 2 is not suitable
    DesignSuitability::create(['nail_art_design_id' => $design2->id, 'sub_criterion_id' => $sub1->id, 'suitability_score' => 2]);
    DesignSuitability::create(['nail_art_design_id' => $design2->id, 'sub_criterion_id' => $sub2->id, 'suitability_score' => 3]);

    $service = new AhpService();
    $recommendations = $service->getRecommendations([$sub1->id, $sub2->id]);

    expect($recommendations)->toHaveCount(2)
        ->and($recommendations->first()['design']->name)->toBe('Warm Wedding Nails')
        ->and($recommendations->first()['rank'])->toBe(1);
});
