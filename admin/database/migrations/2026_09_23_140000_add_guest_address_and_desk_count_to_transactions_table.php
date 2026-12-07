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
        Schema::table('transactions', function (Blueprint $table) {
            if (! Schema::hasColumn('transactions', 'guest_address')) {
                $table->text('guest_address')->nullable()->after('guest_gstin');
            }
            if (! Schema::hasColumn('transactions', 'guest_desk_count')) {
                $table->unsignedTinyInteger('guest_desk_count')->nullable()->after('guest_address');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (Schema::hasColumn('transactions', 'guest_desk_count')) {
                $table->dropColumn('guest_desk_count');
            }
            if (Schema::hasColumn('transactions', 'guest_address')) {
                $table->dropColumn('guest_address');
            }
        });
    }
};
