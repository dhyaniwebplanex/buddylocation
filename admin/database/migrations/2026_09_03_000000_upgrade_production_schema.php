<?php

use App\Http\Controllers\Api\V1\UserController;
use App\Models\AppSetting;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * @var list<string>
     */
    private array $migrationFilenames = [
        '0001_01_01_000000_create_users_table',
        '0001_01_01_000001_create_cache_table',
        '0001_01_01_000002_create_jobs_table',
        '2026_08_03_113544_create_personal_access_tokens_table',
        '2026_08_03_114000_create_contact_form_table',
        '2026_08_03_114100_create_testimonials_table',
        '2026_08_26_100000_create_rooms_table',
        '2026_08_26_100050_create_team_members_table',
        '2026_08_26_100100_create_bookings_table',
        '2026_08_26_100200_create_deposits_table',
        '2026_08_27_150000_create_app_settings_table',
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $this->addSoftDeletesColumns();
        $this->upgradeContactFormShiftTime();
        $this->createTeamMembersTable();
        $this->createRoomsTable();
        $this->createBookingsTable();
        $this->createTransactionsTable();
        $this->createAppSettingsTable();
        $this->migrateAdditionalMembersToTeamMembers();
        $this->seedRoomsIfEmpty();
        $this->seedAppSettingsIfEmpty();
        $this->syncMigrationsTable();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Intentionally minimal — production upgrade is not designed to be reversed safely.
    }

    private function addSoftDeletesColumns(): void
    {
        foreach (['users', 'contact_form', 'testimonials'] as $table) {
            if (Schema::hasTable($table) && ! Schema::hasColumn($table, 'deleted_at')) {
                Schema::table($table, function (Blueprint $blueprint) {
                    $blueprint->softDeletes();
                });
            }
        }
    }

    private function upgradeContactFormShiftTime(): void
    {
        if (! Schema::hasTable('contact_form') || ! Schema::hasColumn('contact_form', 'shift_time')) {
            return;
        }

        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        $column = DB::selectOne(
            'SELECT DATA_TYPE FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE()
               AND TABLE_NAME = ?
               AND COLUMN_NAME = ?',
            ['contact_form', 'shift_time']
        );

        if ($column !== null && strtolower((string) $column->DATA_TYPE) === 'date') {
            DB::statement('ALTER TABLE contact_form MODIFY shift_time DATETIME NULL');
        }
    }

    private function createTeamMembersTable(): void
    {
        if (Schema::hasTable('team_members')) {
            return;
        }

        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_user_id')->constrained('users')->cascadeOnDelete();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone', 50)->nullable();
            $table->json('documents')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('company_user_id');
        });
    }

    private function createRoomsTable(): void
    {
        if (Schema::hasTable('rooms')) {
            return;
        }

        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 50)->unique();
            $table->string('name');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    private function createBookingsTable(): void
    {
        if (Schema::hasTable('bookings')) {
            return;
        }

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('room_id')->constrained('rooms')->restrictOnDelete();
            $table->string('mode', 20);
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->string('status', 20)->default('confirmed');
            $table->text('notes')->nullable();
            $table->boolean('is_complimentary')->default(false);
            $table->unsignedInteger('complimentary_minutes')->default(0);
            $table->string('booked_for_name')->nullable();
            $table->foreignId('team_member_id')->nullable()->constrained('team_members')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['room_id', 'starts_at', 'ends_at']);
            $table->index('user_id');
            $table->index('status');
            $table->index('is_complimentary');
        });
    }

    private function createTransactionsTable(): void
    {
        if (Schema::hasTable('deposits') || Schema::hasTable('transactions')) {
            return;
        }

        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('booking_id')->nullable()->constrained('bookings')->nullOnDelete();
            $table->string('type', 20);
            $table->decimal('amount', 12, 2);
            $table->string('status', 20)->default('pending');
            $table->string('method', 50)->nullable();
            $table->dateTime('paid_at')->nullable();
            $table->date('period_start')->nullable();
            $table->date('period_end')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('user_id');
            $table->index('booking_id');
            $table->index('status');
            $table->index('type');
        });
    }

    private function createAppSettingsTable(): void
    {
        if (Schema::hasTable('app_settings')) {
            return;
        }

        Schema::create('app_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    private function migrateAdditionalMembersToTeamMembers(): void
    {
        if (! Schema::hasColumn('users', 'additional_members')) {
            return;
        }

        $rows = DB::table('users')
            ->whereNotNull('additional_members')
            ->get(['id', 'account_type', 'additional_members']);

        foreach ($rows as $row) {
            if (($row->account_type ?? 'individual') !== 'business') {
                continue;
            }

            $members = json_decode((string) $row->additional_members, true);
            if (! is_array($members) || $members === []) {
                continue;
            }

            $user = User::find($row->id);
            if ($user === null) {
                continue;
            }

            UserController::createTeamMembersForCompany($user, $members);
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('additional_members');
        });
    }

    private function seedRoomsIfEmpty(): void
    {
        if (! Schema::hasTable('rooms') || Room::query()->exists()) {
            return;
        }

        $rooms = [
            ['slug' => 'meeting', 'name' => 'Meeting', 'is_active' => true],
            ['slug' => 'executive', 'name' => 'Executive', 'is_active' => true],
            ['slug' => 'conference', 'name' => 'Conference', 'is_active' => true],
            ['slug' => 'game-table', 'name' => 'Game Table', 'is_active' => true],
            ['slug' => 'printing', 'name' => 'Printing', 'is_active' => true],
        ];

        foreach ($rooms as $room) {
            Room::updateOrCreate(
                ['slug' => $room['slug']],
                ['name' => $room['name'], 'is_active' => $room['is_active']]
            );
        }
    }

    private function seedAppSettingsIfEmpty(): void
    {
        if (! Schema::hasTable('app_settings')) {
            return;
        }

        AppSetting::query()->firstOrCreate(
            ['key' => AppSetting::KEY_CONFERENCE_COMPLIMENTARY_MINUTES],
            ['value' => '120']
        );
    }

    private function syncMigrationsTable(): void
    {
        if (! Schema::hasTable('migrations')) {
            Schema::create('migrations', function (Blueprint $table) {
                $table->id();
                $table->string('migration');
                $table->integer('batch');
            });
        }

        foreach ($this->migrationFilenames as $migration) {
            $exists = DB::table('migrations')->where('migration', $migration)->exists();
            if (! $exists) {
                DB::table('migrations')->insert([
                    'migration' => $migration,
                    'batch' => 1,
                ]);
            }
        }
    }
};
