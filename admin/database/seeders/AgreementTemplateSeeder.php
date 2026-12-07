<?php

namespace Database\Seeders;

use App\Models\AgreementTemplate;
use Illuminate\Database\Seeder;

class AgreementTemplateSeeder extends Seeder
{
    /**
     * Creates the three agreement templates if they are missing.
     * Existing rows (and your edits) are never overwritten.
     */
    public function run(): void
    {
        AgreementTemplate::ensureAll();
    }
}
