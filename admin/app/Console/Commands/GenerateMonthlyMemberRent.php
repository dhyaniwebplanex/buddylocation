<?php

namespace App\Console\Commands;

use App\Mail\MonthlyRentCronMail;
use App\Services\MemberRentBillingService;
use App\Support\MemberMembershipFields;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class GenerateMonthlyMemberRent extends Command
{
    protected $signature = 'members:generate-monthly-rent {--month= : Optional YYYY-MM in Asia/Kolkata}';

    protected $description = 'Generate pending monthly rent transactions for members (1st of month, IST)';

    public function handle(MemberRentBillingService $billing): int
    {
        $tz = MemberMembershipFields::TIMEZONE;
        $monthOption = $this->option('month');
        $month = $monthOption
            ? Carbon::createFromFormat('Y-m', (string) $monthOption, $tz)->startOfMonth()
            : Carbon::now($tz)->startOfMonth();

        $this->info('Generating monthly rent for '.$month->format('M Y').' ('.$tz.')');

        $report = $billing->generateForMonth($month);
        $report['deactivated'] = [];

        $this->line('Created: '.count($report['created']));
        $this->line('Skipped duplicate: '.count($report['skipped_duplicate']));
        $this->line('Skipped other: '.count($report['skipped_other']));

        $adminEmail = config('mail.mailers.smtp.username') ?: config('mail.username');
        if ($adminEmail) {
            try {
                Mail::to($adminEmail)->send(new MonthlyRentCronMail($month->format('M Y'), $report));
                $this->info('Summary email sent to '.$adminEmail);
            } catch (\Throwable $e) {
                Log::warning('Monthly rent cron mail failed: '.$e->getMessage());
                $this->warn('Summary email failed: '.$e->getMessage());
            }
        } else {
            $this->warn('MAIL_USERNAME not set; skipped summary email.');
        }

        return self::SUCCESS;
    }
}
