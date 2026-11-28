<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_diagnosis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('konsultasi_id')->constrained('konsultasi')->cascadeOnDelete();
            $table->foreignId('penyakit_id')->constrained('penyakit')->restrictOnDelete();
            $table->decimal('nilai_cf', 5, 4);
            $table->decimal('persentase', 5, 2);
            $table->boolean('is_utama')->default(false);
            $table->json('rule_terpenuhi')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->index('persentase');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_diagnosis');
    }
};
