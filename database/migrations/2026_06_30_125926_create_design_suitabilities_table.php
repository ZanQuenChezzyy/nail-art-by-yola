<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('design_suitabilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nail_art_design_id')->constrained('nail_art_designs')->cascadeOnDelete();
            $table->foreignId('sub_criterion_id')->constrained('sub_criteria')->cascadeOnDelete();
            $table->integer('suitability_score')->default(0); // 1-9 suitability score
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('design_suitabilities');
    }
};
