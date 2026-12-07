<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Normalize users.desk_count: 6-10→10, 10+→20, numeric stay, invalid/null business→1.
        $users = DB::table('users')->select(['id', 'account_type', 'desk_count'])->get();
        foreach ($users as $row) {
            $accountType = $row->account_type ?? 'individual';
            $normalized = $this->normalizeDeskCountValue($row->desk_count, $accountType === 'business');

            if ((string) ($row->desk_count ?? '') !== (string) ($normalized ?? '')) {
                DB::table('users')->where('id', $row->id)->update(['desk_count' => $normalized]);
            }
        }

        if (! Schema::hasColumn('team_members', 'desk_number')) {
            Schema::table('team_members', function (Blueprint $table) {
                $table->string('desk_number')->nullable()->after('phone');
            });
        }

        if (Schema::hasTable('invoices')) {
            Schema::table('invoices', function (Blueprint $table) {
                if (! Schema::hasColumn('invoices', 'desk_count')) {
                    $table->unsignedTinyInteger('desk_count')->default(1)->after('sac');
                }
                if (! Schema::hasColumn('invoices', 'unit_rate')) {
                    $table->decimal('unit_rate', 12, 2)->nullable()->after('desk_count');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('invoices')) {
            Schema::table('invoices', function (Blueprint $table) {
                if (Schema::hasColumn('invoices', 'unit_rate')) {
                    $table->dropColumn('unit_rate');
                }
                if (Schema::hasColumn('invoices', 'desk_count')) {
                    $table->dropColumn('desk_count');
                }
            });
        }

        if (Schema::hasColumn('team_members', 'desk_number')) {
            Schema::table('team_members', function (Blueprint $table) {
                $table->dropColumn('desk_number');
            });
        }
    }

    private function normalizeDeskCountValue(mixed $value, bool $forBusiness): ?string
    {
        if ($value === null || $value === '') {
            return $forBusiness ? '1' : null;
        }

        $raw = trim((string) $value);

        if ($raw === '6-10') {
            return '10';
        }
        if ($raw === '10+') {
            return '20';
        }

        if (ctype_digit($raw) || (is_numeric($raw) && (string) (int) $raw === $raw)) {
            $n = (int) $raw;
            if ($n < 1) {
                return $forBusiness ? '1' : null;
            }
            if ($n > 20) {
                return '20';
            }

            return (string) $n;
        }

        return $forBusiness ? '1' : null;
    }
};
