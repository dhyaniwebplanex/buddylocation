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
        Schema::table('transactions', function (Blueprint $table) {
            if (! Schema::hasColumn('transactions', 'guest_name')) {
                $table->string('guest_name', 255)->nullable()->after('user_id');
            }
        });

        $this->dropUserIdForeignIfExists();

        Schema::table('transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->change();
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $this->dropUserIdForeignIfExists();

        // Cannot safely restore NOT NULL if guest rows exist; leave nullable on rollback of FK only.
        Schema::table('transactions', function (Blueprint $table) {
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();
        });

        Schema::table('transactions', function (Blueprint $table) {
            if (Schema::hasColumn('transactions', 'guest_name')) {
                $table->dropColumn('guest_name');
            }
        });
    }

    /**
     * Legacy MySQL installs may still use deposits_user_id_foreign after a table rename.
     * SQLite (tests) uses Laravel's default foreign key naming.
     */
    private function dropUserIdForeignIfExists(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'sqlite') {
            // SQLite rebuilds the table; try both possible FK names.
            foreach (['transactions_user_id_foreign', 'deposits_user_id_foreign'] as $name) {
                try {
                    Schema::table('transactions', function (Blueprint $table) use ($name) {
                        $table->dropForeign($name);
                    });

                    return;
                } catch (\Throwable) {
                    // try next
                }
            }

            try {
                Schema::table('transactions', function (Blueprint $table) {
                    $table->dropForeign(['user_id']);
                });
            } catch (\Throwable) {
                // no FK to drop
            }

            return;
        }

        $constraint = collect(DB::select(
            'SELECT CONSTRAINT_NAME
             FROM information_schema.KEY_COLUMN_USAGE
             WHERE TABLE_SCHEMA = DATABASE()
               AND TABLE_NAME = ?
               AND COLUMN_NAME = ?
               AND REFERENCED_TABLE_NAME IS NOT NULL',
            ['transactions', 'user_id']
        ))->pluck('CONSTRAINT_NAME')->first();

        if (! $constraint) {
            return;
        }

        DB::statement('ALTER TABLE `transactions` DROP FOREIGN KEY `'.$constraint.'`');
    }
};
