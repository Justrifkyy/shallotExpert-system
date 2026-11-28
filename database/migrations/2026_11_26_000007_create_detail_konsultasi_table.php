<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_konsultasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('konsultasi_id')->constrained('konsultasi')->cascadeOnDelete();
            $table->foreignId('gejala_id')->constrained('gejala')->restrictOnDelete();
            $table->decimal('cf_user', 3, 2);
            $table->unique(['konsultasi_id', 'gejala_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_konsultasi');
    }
};
