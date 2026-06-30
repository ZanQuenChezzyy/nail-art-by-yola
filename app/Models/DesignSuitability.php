<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DesignSuitability extends Model
{
    use HasFactory;

    protected $fillable = [
        'nail_art_design_id',
        'sub_criterion_id',
        'suitability_score',
    ];

    public function nailArtDesign()
    {
        return $this->belongsTo(NailArtDesign::class);
    }

    public function subCriterion()
    {
        return $this->belongsTo(SubCriterion::class);
    }
}
