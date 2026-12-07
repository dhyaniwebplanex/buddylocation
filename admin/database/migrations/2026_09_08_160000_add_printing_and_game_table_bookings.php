<?php

use App\Models\AppSetting;
use App\Models\Room;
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
        Schema::table('bookings', function (Blueprint $table) {
            if (! Schema::hasColumn('bookings', 'pages')) {
                $table->unsignedInteger('pages')->nullable()->after('complimentary_minutes');
            }
            if (! Schema::hasColumn('bookings', 'complimentary_pages')) {
                $table->unsignedInteger('complimentary_pages')->default(0)->after('pages');
            }
        });

        Room::updateOrCreate(
            ['slug' => 'game-table'],
            ['name' => 'Game Table', 'is_active' => true]
        );

        Room::updateOrCreate(
            ['slug' => 'printing'],
            ['name' => 'Printing', 'is_active' => true]
        );

        AppSetting::setValue(AppSetting::KEY_PRINTING_COMPLIMENTARY_PAGES, 50);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'complimentary_pages')) {
                $table->dropColumn('complimentary_pages');
            }
            if (Schema::hasColumn('bookings', 'pages')) {
                $table->dropColumn('pages');
            }
        });

        Room::query()->whereIn('slug', ['game-table', 'printing'])->delete();
        AppSetting::query()->where('key', AppSetting::KEY_PRINTING_COMPLIMENTARY_PAGES)->delete();
    }
};
