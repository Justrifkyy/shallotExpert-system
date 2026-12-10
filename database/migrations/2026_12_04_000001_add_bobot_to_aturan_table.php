<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('aturan', function (Blueprint $table) {
            $table->decimal('bobot', 3, 2)->default(0.60)->after('penyakit_id');
        });
    }

    public function down(): void
    {
        Schema::table('aturan', function (Blueprint $table) {
            $table->dropColumn('bobot');
        });
    }
};
