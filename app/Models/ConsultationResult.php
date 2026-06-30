<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConsultationResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'consultation_id',
        'nail_art_design_id',
        'rank',
        'score',
    ];

    public function consultation()
    {
        return $this->belongsTo(Consultation::class);
    }

    public function nailArtDesign()
    {
        return $this->belongsTo(NailArtDesign::class);
    }
}
