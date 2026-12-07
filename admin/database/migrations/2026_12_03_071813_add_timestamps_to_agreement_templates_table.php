<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('agreement_templates', 'created_at')) {
            Schema::table('agreement_templates', function (Blueprint $table) {
                $table->timestamps();   // adds created_at and updated_at (nullable)
            });
        }

        // fill the rows that already exist
        DB::table('agreement_templates')
            ->whereNull('created_at')
            ->update([
                'created_at' => now(),
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        Schema::table('agreement_templates', function (Blueprint $table) {
            $table->dropTimestamps();
        });
    }
};