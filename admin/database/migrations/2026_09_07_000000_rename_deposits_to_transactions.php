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
        if (Schema::hasTable('deposits') && ! Schema::hasTable('transactions')) {
            Schema::rename('deposits', 'transactions');
        }

        if (Schema::hasTable('transactions')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->date('period_start')->nullable()->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('transactions') && ! Schema::hasTable('deposits')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->date('period_start')->nullable(false)->change();
            });

            Schema::rename('transactions', 'deposits');
        }
    }
};
