<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilai_cf', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penyakit_id')->constrained('penyakit')->cascadeOnDelete();
            $table->foreignId('gejala_id')->constrained('gejala')->restrictOnDelete();
            $table->decimal('mb', 3, 2);                 // Measure of Belief
            $table->decimal('md', 3, 2)->default(0);     // Measure of Disbelief
            $table->decimal('cf_pakar', 3, 2);           // = mb - md (diisi otomatis oleh model)
            $table->timestamps();
            $table->unique(['penyakit_id', 'gejala_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai_cf');
    }
};
