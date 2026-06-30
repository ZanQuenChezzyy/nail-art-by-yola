<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AhpComparison extends Model
{
    use HasFactory;

    protected $fillable = [
        'criterion_id_1',
        'criterion_id_2',
        'value',
    ];

    public function criterion1()
    {
        return $this->belongsTo(Criterion::class, 'criterion_id_1');
    }

    public function criterion2()
    {
        return $this->belongsTo(Criterion::class, 'criterion_id_2');
    }
}
