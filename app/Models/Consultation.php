<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'customer_email',
        'input_data',
    ];

    protected $casts = [
        'input_data' => 'array',
    ];

    public function results()
    {
        return $this->hasMany(ConsultationResult::class);
    }
}
