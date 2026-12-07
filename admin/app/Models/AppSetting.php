<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class AppSetting extends Model
{
    public const KEY_CONFERENCE_COMPLIMENTARY_MINUTES = 'conference_complimentary_minutes';

    public const KEY_PRINTING_COMPLIMENTARY_PAGES = 'printing_complimentary_pages';

    public const KEY_GST_SUPPLIER_NAME = 'gst_supplier_name';
    public const KEY_GST_SUPPLIER_GSTIN = 'gst_supplier_gstin';
    public const KEY_GST_SUPPLIER_ADDRESS = 'gst_supplier_address';
    public const KEY_GST_SUPPLIER_EMAIL = 'gst_supplier_email';
    public const KEY_GST_INVOICE_NEXT_SEQ = 'gst_invoice_next_seq';

    public const KEY_GST_INVOICE_SHOW_SIGNATURE = 'gst_invoice_show_signature';

    public const KEY_RECAPTCHA_ENABLED = 'recaptcha_enabled';

    public const KEY_RECAPTCHA_SITE_KEY = 'recaptcha_site_key';

    public const KEY_RECAPTCHA_SECRET_KEY = 'recaptcha_secret_key';

    public const KEY_RECAPTCHA_MIN_SCORE = 'recaptcha_min_score';

    public const KEY_AGREEMENT_TEMPLATE  = 'agreement_template';

    public const KEY_AGREEMENT_LAST_SAVED = 'agreement_last_saved';

    public const KEY_AGREEMENT_SIGNATURE_PATH = 'agreement_signature_path';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'key',
        'value',
    ];

    public static function getValue(string $key, ?string $default = null): ?string
    {
        $cached = Cache::remember(
            self::cacheKey($key),
            now()->addMinutes(60),
            function () use ($key) {
                $row = static::query()->where('key', $key)->first();

                return $row?->value;
            }
        );

        return $cached ?? $default;
    }

    public static function getInt(string $key, int $default = 0): int
    {
        $value = self::getValue($key);

        if ($value === null || $value === '') {
            return $default;
        }

        return (int) $value;
    }

    public static function setValue(string $key, string|int|float $value): self
    {
        $setting = static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => (string) $value]
        );

        Cache::forget(self::cacheKey($key));

        return $setting;
    }

    private static function cacheKey(string $key): string
    {
        return 'app_setting:'.$key;
    }
}
