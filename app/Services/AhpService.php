<?php

namespace App\Services;

use App\Models\Criterion;
use App\Models\AhpComparison;
use App\Models\NailArtDesign;
use App\Models\DesignSuitability;

class AhpService
{
    /**
     * Standard AHP Random Index based on matrix size (n)
     */
    protected array $randomIndex = [
        1 => 0.00,
        2 => 0.00,
        3 => 0.58,
        4 => 0.90,
        5 => 1.12,
        6 => 1.24,
        7 => 1.32,
        8 => 1.41,
        9 => 1.45,
        10 => 1.49,
    ];

    /**
     * Calculate Criteria Weights (Eigenvector) and Consistency Ratio (CR)
     */
    public function calculateCriteriaWeights(): array
    {
        $criteria = Criterion::orderBy('id')->get();
        $n = $criteria->count();
        
        if ($n < 2) {
            return ['status' => 'error', 'message' => 'Not enough criteria to compare.'];
        }

        // Build the pairwise comparison matrix
        $matrix = [];
        $colSums = array_fill(0, $n, 0);

        foreach ($criteria as $i => $c1) {
            foreach ($criteria as $j => $c2) {
                // If it's the same criterion, value is 1
                if ($i === $j) {
                    $matrix[$i][$j] = 1;
                } else {
                    $comparison = AhpComparison::where('criterion_id_1', $c1->id)
                        ->where('criterion_id_2', $c2->id)
                        ->first();
                    $matrix[$i][$j] = $comparison ? (float) $comparison->value : 1; // Fallback to 1
                }
                $colSums[$j] += $matrix[$i][$j];
            }
        }

        // Normalize the matrix and calculate Eigenvector (Weights)
        $normalizedMatrix = [];
        $weights = [];

        foreach ($criteria as $i => $c1) {
            $rowSum = 0;
            foreach ($criteria as $j => $c2) {
                if ($colSums[$j] > 0) {
                    $normalizedValue = $matrix[$i][$j] / $colSums[$j];
                } else {
                    $normalizedValue = 0;
                }
                $normalizedMatrix[$i][$j] = $normalizedValue;
                $rowSum += $normalizedValue;
            }
            $weight = $rowSum / $n;
            $weights[$c1->id] = $weight;

            // Update criterion weight in the database
            $c1->update(['weight' => $weight]);
        }

        // Calculate Lambda Max
        $lambdaMax = 0;
        $weightedSumVector = [];
        foreach ($criteria as $i => $c1) {
            $sum = 0;
            foreach ($criteria as $j => $c2) {
                $sum += $matrix[$i][$j] * $weights[$c2->id];
            }
            $weightedSumVector[$i] = $sum;
            if ($weights[$c1->id] > 0) {
                $lambdaMax += $sum / $weights[$c1->id];
            }
        }
        $lambdaMax = $lambdaMax / $n;

        // Calculate Consistency Index (CI)
        $ci = ($lambdaMax - $n) / ($n - 1);

        // Calculate Consistency Ratio (CR)
        $ri = $this->randomIndex[$n] ?? 1.49;
        $cr = $ri > 0 ? $ci / $ri : 0;

        return [
            'status' => 'success',
            'n' => $n,
            'lambda_max' => round($lambdaMax, 4),
            'ci' => round($ci, 4),
            'cr' => round($cr, 4),
            'is_consistent' => $cr <= 0.1,
            'weights' => $weights,
        ];
    }

    /**
     * Calculate and rank alternative nail art designs based on customer input
     *
     * @param array $selectedSubCriteriaIds Array of SubCriterion IDs selected by customer
     * @return \Illuminate\Support\Collection Ranked NailArtDesigns with calculated scores
     */
    public function getRecommendations(array $selectedSubCriteriaIds)
    {
        // Get all active nail art designs
        $designs = NailArtDesign::where('is_active', true)->with('suitabilities')->get();
        $criteria = Criterion::all()->keyBy('id');

        // Pre-fetch all relevant sub-criteria mappings to know which criterion each belongs to
        $subCriteriaMapping = \App\Models\SubCriterion::whereIn('id', $selectedSubCriteriaIds)->pluck('criterion_id', 'id');

        $results = [];

        foreach ($designs as $design) {
            $totalScore = 0;

            // Pluck suitability scores for this design: sub_criterion_id => score
            $designSuitabilities = $design->suitabilities->pluck('suitability_score', 'sub_criterion_id');

            // Calculate the score based on Absolute AHP mapping
            // For each customer selection, we look at how well the design matches that sub_criterion
            // Score = Sum of (Suitability Score * Criterion Weight)
            foreach ($selectedSubCriteriaIds as $subCriterionId) {
                // If design has a score for this selected sub_criterion
                if (isset($designSuitabilities[$subCriterionId])) {
                    $score = $designSuitabilities[$subCriterionId]; // scale 1-9
                    $criterionId = $subCriteriaMapping[$subCriterionId] ?? null;
                    
                    if ($criterionId && isset($criteria[$criterionId])) {
                        $weight = $criteria[$criterionId]->weight;
                        $totalScore += ($score * $weight);
                    }
                }
            }

            $results[] = [
                'design' => $design,
                'score' => $totalScore
            ];
        }

        // Sort descending by score
        usort($results, function($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        // Add rank to results
        foreach ($results as $index => &$result) {
            $result['rank'] = $index + 1;
        }

        return collect($results);
    }
}
