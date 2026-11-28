<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_aturan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aturan_id')->constrained('aturan')->cascadeOnDelete();
            $table->foreignId('gejala_id')->constrained('gejala')->restrictOnDelete();
            $table->unique(['aturan_id', 'gejala_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_aturan');
    }
};
