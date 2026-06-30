<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubCriterion extends Model
{
    use HasFactory;

    protected $fillable = [
        'criterion_id',
        'name',
    ];

    public function criterion()
    {
        return $this->belongsTo(Criterion::class);
    }
}
