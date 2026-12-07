<?php

namespace App\Support;

use App\Models\Booking;
use App\Services\BookingOverlapChecker;

/**
 * Shared HTML email layout (design taken from website/mail.php).
 * Change BRAND / SITE here and every email updates.
 */
class EmailTemplate
{
    public const BRAND = 'Buddy Coworking';

    public const SITE = 'buddylocation.com';

    /**
     * Full page: navy header, $content rows, footer strip.
     * $subtitle and $footer are plain text (escaped here).
     */
    public static function layout(string $subtitle, string $content, ?string $footer = null): string
    {
        $brand = e(self::BRAND);
        $subtitle = e($subtitle);
        $footer = e($footer ?? (self::BRAND.' · '.self::SITE));

        return '<!doctype html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"></head>'
            .'<body style="margin:0;background:#eef2f8;font-family:Arial,Helvetica,sans-serif;color:#0c2456;">'
            .'<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#eef2f8;padding:28px 12px;"><tr><td align="center">'
            .'<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:640px;background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 8px 28px rgba(12,36,86,.10);">'
            .'<tr><td style="background:#082861;padding:28px 32px;"><div style="color:#ffffff;font-size:23px;font-weight:800;">'.$brand.'</div>'
            .'<div style="color:#bfcbea;font-size:13px;margin-top:6px;">'.$subtitle.'</div></td></tr>'
            .$content
            .'<tr><td style="background:#f6f8fc;padding:18px 32px;color:#73809b;font-size:12px;line-height:1.5;">'.$footer.'</td></tr>'
            .'</table></td></tr></table></body></html>';
    }

    /** Pill badge + big heading + small meta line. */
    public static function intro(string $badge, string $heading, string $meta = ''): string
    {
        $metaHtml = $meta !== ''
            ? '<p style="margin:0;color:#667697;font-size:13px;">'.e($meta).'</p>'
            : '';

        return '<tr><td style="padding:28px 32px 12px;">'
            .'<div style="display:inline-block;background:#eaf0ff;color:#0b43c8;border-radius:20px;padding:7px 12px;font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;">'.e($badge).'</div>'
            .'<h1 style="margin:16px 0 7px;font-size:24px;line-height:1.25;color:#0c2456;">'.e($heading).'</h1>'
            .$metaHtml
            .'</td></tr>';
    }

    /**
     * Label / value table. Each row: [label, value, optional extra CSS for the value cell].
     * Label and value are plain text (escaped here).
     *
     * @param  list<array{0: string, 1: string, 2?: string}>  $rows
     */
    public static function table(array $rows): string
    {
        $html = '';
        foreach ($rows as $row) {
            $label = e((string) $row[0]);
            $value = e((string) $row[1]);
            $extra = $row[2] ?? '';

            $html .= '<tr>'
                .'<td style="padding:12px 16px;border-bottom:1px solid #e3e8f2;color:#667697;font-size:12px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;width:38%;">'.$label.'</td>'
                .'<td style="padding:12px 16px;border-bottom:1px solid #e3e8f2;color:#0c2456;font-size:15px;font-weight:600;'.$extra.'">'.$value.'</td>'
                .'</tr>';
        }

        return '<tr><td style="padding:18px 32px;">'
            .'<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border:1px solid #e3e8f2;border-radius:8px;overflow:hidden;">'
            .$html
            .'</table></td></tr>';
    }

    /** Highlighted message box with a small uppercase label (plain text in, line breaks kept). */
    public static function messageBox(string $label, string $text): string
    {
        return '<tr><td style="padding:4px 32px 28px;">'
            .'<div style="font-size:12px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#667697;margin-bottom:9px;">'.e($label).'</div>'
            .'<div style="background:#f6f8fc;border-left:4px solid #0b43c8;border-radius:6px;padding:16px;color:#243b6b;font-size:15px;line-height:1.6;">'.nl2br(e($text)).'</div>'
            .'</td></tr>';
    }

    /** Centered call-to-action button with the plain link underneath. */
    public static function button(string $url, string $label): string
    {
        $u = e($url);

        return '<tr><td style="padding:8px 32px 24px;text-align:center;">'
            .'<a href="'.$u.'" style="display:inline-block;background:#0b43c8;color:#ffffff;padding:13px 30px;border-radius:8px;font-size:14px;font-weight:700;text-decoration:none;">'.e($label).'</a>'
            .'<p style="margin:16px 0 0;font-size:12px;color:#667697;">Direct link: <a href="'.$u.'" style="color:#0b43c8;word-break:break-all;">'.$u.'</a></p>'
            .'</td></tr>';
    }

    /** Free-form block. $html must already be safe HTML. */
    public static function block(string $html, string $padding = '4px 32px 20px'): string
    {
        return '<tr><td style="padding:'.$padding.';">'.$html.'</td></tr>';
    }

    public static function teamSizeLabel(?string $value): string
    {
        return match ($value) {
            'solo' => 'Solo / Freelancer',
            '2-5' => '2–5 members',
            '6-10' => '6–10 members',
            '11-20' => '11–20 members',
            '20+' => '20+ members',
            default => $value ?: 'N/A',
        };
    }

    public static function sourceLabel(?string $value): string
    {
        return match ($value) {
            'google' => 'Google Search',
            'social-media' => 'Social Media',
            'referral' => 'Referral',
            'signage' => 'Signage',
            'other' => 'Other',
            default => $value ?: 'Not specified',
        };
    }

    /** Human readable schedule for a booking (plain text). */
    public static function bookingSchedule(Booking $booking): string
    {
        $tz = BookingOverlapChecker::TIMEZONE;

        if ($booking->mode === Booking::MODE_PAGE_USAGE) {
            $day = $booking->starts_at?->timezone($tz)->format('d M Y');
            $pages = (int) ($booking->pages ?? 0);

            return ($day ?: 'N/A').' · '.$pages.' pages';
        }

        if ($booking->mode === Booking::MODE_FULL_DAY) {
            return ($booking->starts_at?->timezone($tz)->format('d M Y') ?: 'N/A').' (Full day)';
        }

        $from = $booking->starts_at?->timezone($tz)->format('d M Y H:i');
        $to = $booking->ends_at?->timezone($tz)->format('d M Y H:i');

        return ($from ?: 'N/A').' → '.($to ?: 'N/A');
    }
}