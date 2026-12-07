<?php

namespace Tests\Unit;

use App\Models\TeamMember;
use App\Models\User;
use App\Support\DeskCapacity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DeskCapacityTest extends TestCase
{
    use RefreshDatabase;

    #[DataProvider('normalizeProvider')]
    public function test_normalize_maps_legacy_and_numeric_values(mixed $input, bool $forBusiness, ?int $expected): void
    {
        $this->assertSame($expected, DeskCapacity::normalize($input, $forBusiness));
    }

    /**
     * @return array<string, array{0: mixed, 1: bool, 2: ?int}>
     */
    public static function normalizeProvider(): array
    {
        return [
            'business null → 1' => [null, true, 1],
            'business empty → 1' => ['', true, 1],
            'business 6-10 → 10' => ['6-10', true, 10],
            'business 10+ → 20' => ['10+', true, 20],
            'business numeric string' => ['5', true, 5],
            'business int' => [12, true, 12],
            'business invalid → 1' => ['solo', true, 1],
            'business clamp high' => ['99', true, 20],
            'business clamp low' => ['0', true, 1],
            'individual null → null' => [null, false, null],
            'individual value → null' => ['5', false, null],
        ];
    }

    public function test_count_creatable_members_skips_blank_rows(): void
    {
        $this->assertSame(2, DeskCapacity::countCreatableMembers([
            ['name' => 'A', 'email' => ''],
            ['name' => '', 'email' => '', 'phone' => ''],
            ['name' => '', 'email' => 'b@x.com'],
            'not-array',
        ]));
    }

    public function test_assert_create_members_match_capacity(): void
    {
        DeskCapacity::assertCreateMembersMatchCapacity(2, [
            ['name' => 'A', 'email' => 'a@x.com'],
            ['name' => 'B', 'email' => 'b@x.com'],
        ]);

        $this->expectException(ValidationException::class);
        DeskCapacity::assertCreateMembersMatchCapacity(3, [
            ['name' => 'A', 'email' => 'a@x.com'],
        ]);
    }

    public function test_assert_exact_fill_for_business(): void
    {
        $user = User::factory()->create([
            'role' => 'member',
            'account_type' => 'business',
            'desk_count' => '2',
        ]);

        try {
            DeskCapacity::assertExactFill($user);
            $this->fail('Expected ValidationException for underfilled desks');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('team_members', $e->errors());
        }

        TeamMember::create(['company_user_id' => $user->id, 'name' => 'A', 'email' => 'a@fill.test']);
        TeamMember::create(['company_user_id' => $user->id, 'name' => 'B', 'email' => 'b@fill.test']);

        DeskCapacity::assertExactFill($user->fresh());

        $individual = User::factory()->create([
            'role' => 'member',
            'account_type' => 'individual',
        ]);
        DeskCapacity::assertExactFill($individual);
    }
}
