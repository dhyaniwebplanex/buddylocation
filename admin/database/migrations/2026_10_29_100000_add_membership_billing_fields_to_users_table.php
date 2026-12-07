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
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'joining_date')) {
                $table->date('joining_date')->nullable()->after('notes');
            }
            if (! Schema::hasColumn('users', 'last_date')) {
                $table->date('last_date')->nullable()->after('joining_date');
            }
            if (! Schema::hasColumn('users', 'rent_amount')) {
                $table->decimal('rent_amount', 10, 2)->nullable()->after('last_date');
            }
            if (! Schema::hasColumn('users', 'auto_rent_gst')) {
                $table->boolean('auto_rent_gst')->default(false)->after('rent_amount');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            foreach (['auto_rent_gst', 'rent_amount', 'last_date', 'joining_date'] as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
