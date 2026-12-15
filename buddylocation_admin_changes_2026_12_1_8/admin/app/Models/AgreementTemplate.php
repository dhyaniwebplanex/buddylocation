<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * One editable agreement body per agreement type (row = one template, addressed by id).
 *
 * NOTE: not to be confused with App\Services\AgreementTemplate, which only holds
 * the built-in default text (defaultHtml()).
 */
class AgreementTemplate extends Model
{
    /** The three agreement types (created automatically when missing). */
    public const NAMES = [
        'Solo Freelancer Agreement',
        'Business Group Members without GST',
        'Business Group Members with GST',
    ];

    protected $table = 'agreement_templates';

    protected $fillable = ['template_name', 'template_content'];

    /**
     * Text a brand-new template row starts with: the template that was saved before
     * the three-type feature existed (so no edits are lost), else the built-in default.
     */
    public static function seedContent(): string
    {
        $legacy = AppSetting::getValue(AppSetting::KEY_AGREEMENT_TEMPLATE) ?? '';

        return trim(strip_tags($legacy)) !== ''
            ? $legacy
            : \App\Services\AgreementTemplate::defaultHtml();
    }

    /** Get the row for a type name, creating it from seedContent() if it does not exist yet. */
    public static function findOrSeed(string $name): self
    {
        return static::firstOrCreate(
            ['template_name' => $name],
            ['template_content' => static::seedContent()]
        );
    }

    /** The three templates ordered by id (creates any that are missing). */
       /**
     * The three templates ordered by id. Missing ones are created from NAMES.
     * Looked up by id, never by name, so renaming a template does not create a duplicate.
     */
    public static function ensureAll(): Collection
    {
        $limit = count(self::NAMES);
        $rows  = static::query()->orderBy('id')->get();

        if ($rows->count() < $limit) {
            $missing = array_values(array_diff(self::NAMES, $rows->pluck('template_name')->all()));
            foreach ($missing as $name) {
                if (static::query()->count() >= $limit) {
                    break;
                }
                static::create(['template_name' => $name, 'template_content' => static::seedContent()]);
            }
            $rows = static::query()->orderBy('id')->get();
        }

        return $rows->take($limit)->values();
    }
    /** Row for an id; a missing/unknown id falls back to the first template. */
    public static function resolve(?int $id): self
    {
        $row = $id ? static::find($id) : null;

        return $row ?? static::ensureAll()->first();
    }

    /** Body HTML for an id (never empty). */
    public static function contentFor(?int $id): string
    {
        $content = (string) static::resolve($id)->template_content;

        return trim(strip_tags($content)) !== ''
            ? $content
            : \App\Services\AgreementTemplate::defaultHtml();
    }
}
