<?php

namespace App\Console\Commands;

use App\Services\MemberRentBillingService;
use Illuminate\Console\Command;

class DeactivateExpiredMembers extends Command
{
    protected $signature = 'members:deactivate-expired';

    protected $description = 'Disable members whose last_date has passed (Asia/Kolkata)';

    public function handle(MemberRentBillingService $billing): int
    {
        $deactivated = $billing->deactivateExpired();
        $this->info('Deactivated '.count($deactivated).' member(s).');

        foreach ($deactivated as $row) {
            $this->line("- {$row['name']} (last {$row['last_date']})");
        }

        return self::SUCCESS;
    }
}
