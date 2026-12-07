<?php

namespace App\Mail;

use App\Support\EmailTemplate as T;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MonthlyRentCronMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array{
     *     created: list<array<string, mixed>>,
     *     skipped_duplicate: list<array<string, mixed>>,
     *     skipped_other: list<array<string, mixed>>,
     *     deactivated?: list<array<string, mixed>>
     * }  $report
     */
    public function __construct(
        public string $monthLabel,
        public array $report
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Monthly rent cron ('.$this->monthLabel.')',
        );
    }

    public function content(): Content
    {
        return new Content(
            htmlString: $this->buildHtml(),
        );
    }

    protected function buildHtml(): string
    {
        $created = $this->report['created'] ?? [];
        $duplicates = $this->report['skipped_duplicate'] ?? [];
        $skippedOther = $this->report['skipped_other'] ?? [];
        $deactivated = $this->report['deactivated'] ?? [];

        $emptyRent = array_values(array_filter(
            $skippedOther,
            static fn (array $row): bool => ($row['reason'] ?? '') === 'no_rent'
        ));
        $otherSkips = array_values(array_filter(
            $skippedOther,
            static fn (array $row): bool => ($row['reason'] ?? '') !== 'no_rent'
        ));

        $content = T::intro(
            'Monthly report',
            'Monthly rent cron ('.$this->monthLabel.')',
            'Summary of rent invoices created and members skipped this run.'
        );

        $content .= $this->section('Created', count($created), $this->createdRowsHtml($created));
        $content .= $this->section('Skipped (already billed)', count($duplicates), $this->alreadyBilledRowsHtml($duplicates));
        $content .= $this->section('Skipped (empty rent amount)', count($emptyRent), $this->nameOnlyRowsHtml($emptyRent));

        if ($otherSkips !== []) {
            $content .= $this->section('Skipped (other)', count($otherSkips), $this->otherSkipRowsHtml($otherSkips));
        }

        $content .= $this->section('Deactivated (last date passed)', count($deactivated), $this->deactivatedRowsHtml($deactivated));

        return T::layout('Monthly rent summary', $content);
    }

    protected function section(string $title, int $count, string $bodyHtml): string
    {
        $heading = '<div style="margin:0 0 10px;font-size:12px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#667697;">'
            .e($title).' <span style="color:#0b43c8;">('.$count.')</span></div>';

        return T::block($heading.$bodyHtml, '10px 32px 14px');
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     */
    protected function createdRowsHtml(array $rows): string
    {
        if ($rows === []) {
            return $this->emptyNote();
        }

        $html = $this->tableOpen();
        $html .= $this->headerRow(['Member', 'Amount', 'Period']);
        foreach ($rows as $row) {
            $html .= $this->dataRow([
                e((string) ($row['name'] ?? '')),
                '₹'.e((string) ($row['amount'] ?? '')),
                e($this->periodLabel($row)),
            ], [null, 'text-align:right; white-space:nowrap;', 'white-space:nowrap; color:#667697;']);
        }

        return $html.'</table>';
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     */
    protected function alreadyBilledRowsHtml(array $rows): string
    {
        if ($rows === []) {
            return $this->emptyNote();
        }

        $html = $this->tableOpen();
        $html .= $this->headerRow(['Member', 'Amount', 'Period', 'Reason']);
        foreach ($rows as $row) {
            $html .= $this->dataRow([
                e((string) ($row['name'] ?? '')),
                '₹'.e((string) ($row['amount'] ?? '')),
                e($this->periodLabel($row)),
                'Already billed',
            ], [null, 'text-align:right; white-space:nowrap;', 'white-space:nowrap; color:#667697;', 'color:#667697;']);
        }

        return $html.'</table>';
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     */
    protected function nameOnlyRowsHtml(array $rows): string
    {
        if ($rows === []) {
            return $this->emptyNote();
        }

        $html = $this->tableOpen();
        foreach ($rows as $row) {
            $html .= $this->dataRow([e((string) ($row['name'] ?? ''))]);
        }

        return $html.'</table>';
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     */
    protected function otherSkipRowsHtml(array $rows): string
    {
        if ($rows === []) {
            return $this->emptyNote();
        }

        $html = $this->tableOpen();
        $html .= $this->headerRow(['Member', 'Reason']);
        foreach ($rows as $row) {
            $html .= $this->dataRow([
                e((string) ($row['name'] ?? '')),
                e($this->humanizeSkipReason((string) ($row['reason'] ?? ''))),
            ], [null, 'color:#667697;']);
        }

        return $html.'</table>';
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     */
    protected function deactivatedRowsHtml(array $rows): string
    {
        if ($rows === []) {
            return $this->emptyNote();
        }

        $html = $this->tableOpen();
        $html .= $this->headerRow(['Member', 'Last date']);
        foreach ($rows as $row) {
            $html .= $this->dataRow([
                e((string) ($row['name'] ?? '')),
                e((string) ($row['last_date'] ?? '')),
            ], [null, 'white-space:nowrap; color:#667697;']);
        }

        return $html.'</table>';
    }

    /**
     * @param  array<string, mixed>  $row
     */
    protected function periodLabel(array $row): string
    {
        $start = (string) ($row['period_start'] ?? '');
        $end = (string) ($row['period_end'] ?? '');
        if ($start === '' && $end === '') {
            return '—';
        }

        return trim($start.' → '.$end, ' →');
    }

    protected function humanizeSkipReason(string $reason): string
    {
        return match ($reason) {
            'already_billed' => 'Already billed',
            'no_rent' => 'Empty rent amount',
            'inactive' => 'Member inactive',
            'no_joining_date' => 'Missing joining date',
            'no_overlap' => 'No billable days in month',
            default => $reason !== '' ? ucfirst(str_replace('_', ' ', $reason)) : '—',
        };
    }

    protected function emptyNote(): string
    {
        return '<p style="margin:0;font-size:13px;color:#667697;">None</p>';
    }

    protected function tableOpen(): string
    {
        return '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border:1px solid #e3e8f2;border-radius:8px;overflow:hidden;border-collapse:separate;font-size:14px;color:#0c2456;">';
    }

    /**
     * @param  list<string>  $labels
     */
    protected function headerRow(array $labels): string
    {
        $cells = '';
        foreach ($labels as $i => $label) {
            $align = $i === 1 && $label === 'Amount' ? 'text-align:right;' : 'text-align:left;';
            $cells .= '<th style="padding:10px 12px;background:#f6f8fc;'.$align.'font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#667697;border-bottom:1px solid #e3e8f2;">'.e($label).'</th>';
        }

        return '<tr>'.$cells.'</tr>';
    }

    /**
     * @param  list<string>  $cells  already escaped HTML
     * @param  list<string|null>  $styles
     */
    protected function dataRow(array $cells, array $styles = []): string
    {
        $html = '<tr>';
        foreach ($cells as $i => $cell) {
            $style = $styles[$i] ?? '';
            $html .= '<td style="padding:11px 12px;vertical-align:top;border-bottom:1px solid #eef1f7;font-weight:600;'.$style.'">'.$cell.'</td>';
        }

        return $html.'</tr>';
    }
}