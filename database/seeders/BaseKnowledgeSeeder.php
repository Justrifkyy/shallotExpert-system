<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Basis seeder yang membaca database/data/knowledge_base.json
 * (bersumber dari Tabel 1-6 proposal).
 */
abstract class BaseKnowledgeSeeder extends Seeder
{
    protected function kb(): array
    {
        return json_decode(
            file_get_contents(database_path('data/knowledge_base.json')),
            true,
            512,
            JSON_THROW_ON_ERROR
        );
    }
}
