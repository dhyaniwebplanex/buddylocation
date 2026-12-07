<?php

namespace App\Services;

use App\Models\AgreementTemplate as AgreementTemplateModel;
use App\Models\AppSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\Element\Section;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Shared\Html;
use PhpOffice\PhpWord\SimpleType\Jc;

class AgreementService
{
    /** Document header title (for DOCX fallback). */
    private const DOC_HEADER_TITLE = 'Agreement';

    /**
     * Replace {{placeholder}} tokens in a template string with actual data values.
     * Supports both underscore and spaced tokens (e.g. {{desk_count}} and {{desk count}}),
     * single braces {token}, and generates formatted numbers, words, and dates.
     *
     * @param  array<string, mixed>  $data
     */
    public function replacePlaceholders(string $template, array $data): string
    {
        if ($template === '') {
            return '';
        }

        // Dates
        $agrRaw   = (string) ($data['agreement_date'] ?? '');
        $agrTime  = !empty($agrRaw) ? strtotime($agrRaw) : false;
        $day      = $agrTime ? date('j', $agrTime) : '';
        $month    = $agrTime ? date('F', $agrTime) : '';
        $year     = $agrTime ? date('Y', $agrTime) : '';
        $agrFormatted = $agrTime ? date('d/m/Y', $agrTime) : $agrRaw;

        // If date was entered as YYYY-MM-DD from an HTML5 datepicker, format as "j day of F, Y"
        $agrDisplay = $agrRaw;
        if ($agrTime && preg_match('/^\d{4}-\d{2}-\d{2}$/', trim($agrRaw))) {
            $agrDisplay = $day . ' day of ' . $month . ', ' . $year;
        }

        $startRaw  = (string) ($data['start_date'] ?? '');
        $startTime = !empty($startRaw) ? strtotime($startRaw) : false;
        $startFormatted = $startTime ? date('d/m/Y', $startTime) : $startRaw;
        $startDisplay = $startRaw;
        if ($startTime && preg_match('/^\d{4}-\d{2}-\d{2}$/', trim($startRaw))) {
            $startDisplay = $startFormatted;
        }

        // Rents
        $totalRentRaw = $data['total_rent'] ?? null;
        $totalRentFormatted = '';
        $totalRentWords = '';
        if ($totalRentRaw !== null && is_numeric($totalRentRaw)) {
            $floatVal = (float) $totalRentRaw;
            $totalRentFormatted = number_format($floatVal, 2);
            $totalRentWords = $this->numberToWords((int) round($floatVal));
        } elseif ($totalRentRaw !== null) {
            $totalRentFormatted = (string) $totalRentRaw;
        }

        $singleRentRaw = $data['single_rent'] ?? null;
        $singleRentFormatted = '';
        $singleRentWords = '';
        if ($singleRentRaw !== null && is_numeric($singleRentRaw)) {
            $floatVal = (float) $singleRentRaw;
            $singleRentFormatted = number_format($floatVal, 2);
            $singleRentWords = $this->numberToWords((int) round($floatVal));
        } elseif ($singleRentRaw !== null) {
            $singleRentFormatted = (string) $singleRentRaw;
        }

        $deskCount = $data['desk_count'] !== null ? (string) $data['desk_count'] : '';
        $nameOnly = trim((string) ($data['name'] ?? ''));
// Prefix prints ONLY where the template contains {{prefix}}; {{name}} is the name alone.
$prefix = trim((string) ($data['prefix'] ?? ''));
if ($prefix !== '' && stripos($nameOnly, $prefix) === 0) { $prefix = ''; }
$fullName = $nameOnly;

        // Signature image tag
        $signatureHtml = '';
        if (!empty($data['show_signature'])) {
            $sigRel = AppSetting::getValue(AppSetting::KEY_AGREEMENT_SIGNATURE_PATH);
            if ($sigRel && Storage::disk('public')->exists($sigRel)) {
                $fullSigPath = Storage::disk('public')->path($sigRel);
                $mime = mime_content_type($fullSigPath) ?: 'image/png';
                $base64 = base64_encode((string) file_get_contents($fullSigPath));
                $signatureHtml = '<img src="data:' . $mime . ';base64,' . $base64 . '" style="max-height:55px;max-width:180px;object-fit:contain;display:block;margin-bottom:6px;" alt="Signature" />';
            }
        }

        $replacements = [
            // Name
           '{{name}}'        => htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8'),
'{{ name }}'      => htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8'),
'{name}'          => htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8'),
'{{name_only}}'   => htmlspecialchars($nameOnly, ENT_QUOTES, 'UTF-8'),
'{{prefix}}'   => htmlspecialchars($prefix, ENT_QUOTES, 'UTF-8'),
'{{ prefix }}' => htmlspecialchars($prefix, ENT_QUOTES, 'UTF-8'),
'{prefix}'     => htmlspecialchars($prefix, ENT_QUOTES, 'UTF-8'),
            // Address
            '{{address}}'            => htmlspecialchars((string) ($data['address'] ?? ''), ENT_QUOTES, 'UTF-8'),
            '{{ address }}'          => htmlspecialchars((string) ($data['address'] ?? ''), ENT_QUOTES, 'UTF-8'),
            '{address}'              => htmlspecialchars((string) ($data['address'] ?? ''), ENT_QUOTES, 'UTF-8'),

            // Desk count
            '{{desk_count}}'         => htmlspecialchars($deskCount, ENT_QUOTES, 'UTF-8'),
            '{{ desk_count }}'       => htmlspecialchars($deskCount, ENT_QUOTES, 'UTF-8'),
            '{{desk count}}'         => htmlspecialchars($deskCount, ENT_QUOTES, 'UTF-8'),
            '{{ desk count }}'       => htmlspecialchars($deskCount, ENT_QUOTES, 'UTF-8'),
            '{desk_count}'           => htmlspecialchars($deskCount, ENT_QUOTES, 'UTF-8'),
            '{desk count}'           => htmlspecialchars($deskCount, ENT_QUOTES, 'UTF-8'),

            // Total rent & words
            '{{total_rent}}'         => htmlspecialchars($totalRentFormatted, ENT_QUOTES, 'UTF-8'),
            '{{ total_rent }}'       => htmlspecialchars($totalRentFormatted, ENT_QUOTES, 'UTF-8'),
            '{{total rent}}'         => htmlspecialchars($totalRentFormatted, ENT_QUOTES, 'UTF-8'),
            '{{ total rent }}'       => htmlspecialchars($totalRentFormatted, ENT_QUOTES, 'UTF-8'),
            '{total_rent}'           => htmlspecialchars($totalRentFormatted, ENT_QUOTES, 'UTF-8'),
            '{total rent}'           => htmlspecialchars($totalRentFormatted, ENT_QUOTES, 'UTF-8'),

            '{{total_rent_words}}'   => htmlspecialchars($totalRentWords, ENT_QUOTES, 'UTF-8'),
            '{{ total_rent_words }}' => htmlspecialchars($totalRentWords, ENT_QUOTES, 'UTF-8'),
            '{{total rent words}}'   => htmlspecialchars($totalRentWords, ENT_QUOTES, 'UTF-8'),
            '{{ total rent words }}' => htmlspecialchars($totalRentWords, ENT_QUOTES, 'UTF-8'),

            // Single rent & words
            '{{single_rent}}'        => htmlspecialchars($singleRentFormatted, ENT_QUOTES, 'UTF-8'),
            '{{ single_rent }}'      => htmlspecialchars($singleRentFormatted, ENT_QUOTES, 'UTF-8'),
            '{{single rent}}'        => htmlspecialchars($singleRentFormatted, ENT_QUOTES, 'UTF-8'),
            '{{ single rent }}'      => htmlspecialchars($singleRentFormatted, ENT_QUOTES, 'UTF-8'),
            '{single_rent}'          => htmlspecialchars($singleRentFormatted, ENT_QUOTES, 'UTF-8'),
            '{single rent}'          => htmlspecialchars($singleRentFormatted, ENT_QUOTES, 'UTF-8'),

            '{{single_rent_words}}'  => htmlspecialchars($singleRentWords, ENT_QUOTES, 'UTF-8'),
            '{{ single_rent_words }}'=> htmlspecialchars($singleRentWords, ENT_QUOTES, 'UTF-8'),
            '{{single rent words}}'  => htmlspecialchars($singleRentWords, ENT_QUOTES, 'UTF-8'),
            '{{ single rent words }}'=> htmlspecialchars($singleRentWords, ENT_QUOTES, 'UTF-8'),

            // Agreement date components
            '{{agreement_date}}'           => htmlspecialchars($agrRaw, ENT_QUOTES, 'UTF-8'),
            '{{ agreement_date }}'         => htmlspecialchars($agrRaw, ENT_QUOTES, 'UTF-8'),
            '{{agreement date}}'           => htmlspecialchars($agrRaw, ENT_QUOTES, 'UTF-8'),
            '{{ agreement date }}'         => htmlspecialchars($agrRaw, ENT_QUOTES, 'UTF-8'),
            '{agreement_date}'             => htmlspecialchars($agrRaw, ENT_QUOTES, 'UTF-8'),
            '{agreement date}'             => htmlspecialchars($agrRaw, ENT_QUOTES, 'UTF-8'),

            '{{formatted_agreement_date}}' => htmlspecialchars($agrFormatted, ENT_QUOTES, 'UTF-8'),
            '{{ formatted_agreement_date }}' => htmlspecialchars($agrFormatted, ENT_QUOTES, 'UTF-8'),

            '{{day}}'                      => htmlspecialchars($day, ENT_QUOTES, 'UTF-8'),
            '{day}'                        => htmlspecialchars($day, ENT_QUOTES, 'UTF-8'),
            '{{month}}'                    => htmlspecialchars($month, ENT_QUOTES, 'UTF-8'),
            '{month}'                      => htmlspecialchars($month, ENT_QUOTES, 'UTF-8'),
            '{{year}}'                     => htmlspecialchars($year, ENT_QUOTES, 'UTF-8'),
            '{year}'                       => htmlspecialchars($year, ENT_QUOTES, 'UTF-8'),

            // Start date
            '{{start_date}}'               => htmlspecialchars($startRaw, ENT_QUOTES, 'UTF-8'),
            '{{ start_date }}'             => htmlspecialchars($startRaw, ENT_QUOTES, 'UTF-8'),
            '{{start date}}'               => htmlspecialchars($startRaw, ENT_QUOTES, 'UTF-8'),
            '{{ start date }}'             => htmlspecialchars($startRaw, ENT_QUOTES, 'UTF-8'),
            '{start_date}'                 => htmlspecialchars($startRaw, ENT_QUOTES, 'UTF-8'),
            '{start date}'                 => htmlspecialchars($startRaw, ENT_QUOTES, 'UTF-8'),

            '{{formatted_start_date}}'     => htmlspecialchars($startFormatted, ENT_QUOTES, 'UTF-8'),
            '{{ formatted_start_date }}'   => htmlspecialchars($startFormatted, ENT_QUOTES, 'UTF-8'),

            // Signatory name
            '{{signatory_name}}'     => htmlspecialchars((string) ($data['signatory_name'] ?? ''), ENT_QUOTES, 'UTF-8'),
            '{{ signatory_name }}'   => htmlspecialchars((string) ($data['signatory_name'] ?? ''), ENT_QUOTES, 'UTF-8'),
            '{{signatory name}}'     => htmlspecialchars((string) ($data['signatory_name'] ?? ''), ENT_QUOTES, 'UTF-8'),
            '{{ signatory name }}'   => htmlspecialchars((string) ($data['signatory_name'] ?? ''), ENT_QUOTES, 'UTF-8'),
            '{signatory_name}'       => htmlspecialchars((string) ($data['signatory_name'] ?? ''), ENT_QUOTES, 'UTF-8'),
            '{signatory name}'       => htmlspecialchars((string) ($data['signatory_name'] ?? ''), ENT_QUOTES, 'UTF-8'),

            // Signature placeholders (raw HTML image tag)
            '{{signature}}'          => $signatureHtml,
            '{{ signature }}'        => $signatureHtml,
            '{{signature_licensor}}' => $signatureHtml,
            '{{ signature_licensor }}' => $signatureHtml,
            '{{sign}}'               => $signatureHtml,
            '{sign}'                 => $signatureHtml,
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $template);
    }

    /**
     * Generate an official PDF agreement from form data.
     * Matches the reference document layout (Letter, 1-inch margins, DejaVu Serif typography,
     * crisp spacing, left-aligned headings, clean lists, and optional signature image).
     *
     * Stores the PDF in public/agreements/ and returns the relative storage path.
     *
     * @param  array<string, mixed>  $data
     *
     * @throws \Throwable
     */
    public function generatePdf(array $data): string
    {
        $template = AgreementTemplateModel::contentFor(isset($data['template_id']) ? (int) $data['template_id'] : null);

        // If date was entered as YYYY-MM-DD from an HTML5 datepicker, format nicely for agreement document
        if (!empty($data['agreement_date']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $data['agreement_date'])) {
            $t = strtotime((string) $data['agreement_date']);
            if ($t) {
                $data['agreement_date'] = date('j', $t) . ' day of ' . date('F, Y', $t);
            }
        }
        if (!empty($data['start_date']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $data['start_date'])) {
            $t = strtotime((string) $data['start_date']);
            if ($t) {
                $data['start_date'] = date('d/m/Y', $t);
            }
        }

        $htmlContent = $this->replacePlaceholders($template, $data);

        // If signature is enabled but the template has no {{signature}} placeholder,
        // attach the signature image above the Licensor signature line.
        if (!empty($data['show_signature']) && !str_contains($template, '{{signature') && !str_contains($template, '{sign')) {
            $htmlContent = $this->injectSignatureImage($htmlContent, $data);
        }

        $fullHtml = $this->buildPdfHtml($htmlContent);

        $pdf = Pdf::loadHTML($fullHtml)
            ->setPaper('letter', 'portrait')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled'      => true,
                'chroot'               => [public_path(), base_path(), '/usr/share/fonts'],
                'defaultFont'          => 'Caladea',
            ]);

        Storage::disk('public')->makeDirectory('agreements');

        $slug         = \Illuminate\Support\Str::slug((string) ($data['name'] ?? 'agreement')) ?: 'agreement';
        $filename     = 'agreement_' . $slug . '_' . time() . '_' . uniqid() . '.pdf';
        $relativePath = 'agreements/' . $filename;

        Storage::disk('public')->put($relativePath, $pdf->output());

        return $relativePath;
    }

    /**
     * Builds the complete, printer-ready HTML document for DomPDF.
     * Enforces exact margin, font, line-height, and paragraph spacing
     * matching the official reference agreement.
     */
    public function buildPdfHtml(string $bodyHtml): string
    {
        // Normalize any inline page-break style that TinyMCE or users might inject
        $cleanedHtml = preg_replace('/style=[\x22\x27][^\x22\x27]*page-break[^\x22\x27]*[\x22\x27]/i', '', $bodyHtml);

        // Ensure the Rupee symbol ₹ uses DejaVu Serif glyph for clean rendering in DomPDF
        $cleanedHtml = str_replace('₹', '<span class="rupee">₹</span>', $cleanedHtml);

        $regFont         = public_path('fonts/Caladea-Regular.ttf');
        $boldFont        = public_path('fonts/Caladea-Bold.ttf');
        $italicFont      = public_path('fonts/Caladea-Italic.ttf');
        $boldItalicFont  = public_path('fonts/Caladea-BoldItalic.ttf');
        $dejaVuFont      = public_path('fonts/DejaVuSerif.ttf');

        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<title>Leave and License Agreement</title>
<style>
    @font-face {
        font-family: "Caladea";
        font-style: normal;
        font-weight: normal;
        src: url("{$regFont}") format("truetype");
    }
    @font-face {
        font-family: "Caladea";
        font-style: normal;
        font-weight: bold;
        src: url("{$boldFont}") format("truetype");
    }
    @font-face {
        font-family: "Caladea";
        font-style: italic;
        font-weight: normal;
        src: url("{$italicFont}") format("truetype");
    }
    @font-face {
        font-family: "Caladea";
        font-style: italic;
        font-weight: bold;
        src: url("{$boldItalicFont}") format("truetype");
    }
    @font-face {
        font-family: "DejaVu Serif";
        font-style: normal;
        font-weight: normal;
        src: url("{$dejaVuFont}") format("truetype");
    }

    @page {
        size: letter portrait;
        margin: 72pt;
    }
    * {
        box-sizing: border-box;
    }
    body {
        font-family: "Caladea", Cambria, Georgia, serif;
        font-size: 11pt;
        line-height: 1.35;
        color: #000000;
        margin: 0;
        padding: 0;
        text-rendering: optimizeLegibility;
    }
    p {
        margin: 0 0 10pt 0;
        padding: 0;
    }
    p:empty {
        min-height: 10pt;
        margin-bottom: 10pt;
    }
    h1, h2, h3, h4, h5, h6 {
        font-family: "Caladea", Cambria, "DejaVu Serif", Georgia, serif;
        font-size: 11pt;
        font-weight: bold;
        margin: 0 0 9pt 0;
        text-align: left;
        color: #000000;
    }
    ul, ol {
        margin: 0 0 9pt 0;
        padding-left: 20pt;
    }
    li {
        margin-bottom: 3pt;
        line-height: 1.35;
    }
    strong, b {
        font-weight: bold;
    }
    em, i {
        font-style: italic;
    }
    u {
        text-decoration: underline;
    }
    .rupee {
        font-family: "DejaVu Serif", serif;
        font-weight: normal;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 9pt;
    }
    td, th {
        padding: 4pt 6pt;
        vertical-align: top;
    }
    .page-break, .pagebreak, .mce-pagebreak, hr.page-break, div.page-break, p.pagebreak {
        page-break-after: always;
        page-break-before: avoid;
        height: 0;
        line-height: 0;
        border: none;
        margin: 0;
        padding: 0;
        display: block;
    }
    .sig-img {
        max-height: 55px;
        max-width: 180px;
        object-fit: contain;
        display: block;
        margin-bottom: 4px;
    }
</style>
</head>
<body>
{$cleanedHtml}
</body>
</html>
HTML;
    }

    /**
     * Inject the signature image above the Licensor's signature line if present,
     * or append it in the Licensor block.
     */
    private function injectSignatureImage(string $html, array $data): string
    {
        $sigRel = AppSetting::getValue(AppSetting::KEY_AGREEMENT_SIGNATURE_PATH);
        if (!$sigRel || !Storage::disk('public')->exists($sigRel)) {
            return $html;
        }

        $fullSigPath = Storage::disk('public')->path($sigRel);
        $mime = mime_content_type($fullSigPath) ?: 'image/png';
        $base64 = base64_encode((string) file_get_contents($fullSigPath));
        $img = '<img class="sig-img" src="data:' . $mime . ';base64,' . $base64 . '" alt="Signature" /><br/>';

        // Try replacing before the first "Signature:" line in the Licensor section
        if (preg_match('/(Licensor[^\n<]*<\/p>[\s\S]*?)(Signature\s*:)/i', $html, $matches)) {
            return preg_replace('/(Licensor[^\n<]*<\/p>[\s\S]*?)(Signature\s*:)/i', '$1' . addcslashes($img, '$') . '$2', $html, 1);
        }

        // Fallback: replace first "Signature:" with image + "Signature:"
        if (stripos($html, 'Signature:') !== false) {
            $pos = stripos($html, 'Signature:');
            return substr_replace($html, $img . 'Signature:', $pos, strlen('Signature:'));
        }

        return $html . '<p>' . $img . '</p>';
    }

    /**
     * Converts an integer to Indian words (Lakh, Crore, etc.).
     */
    public function numberToWords(int $number): string
    {
        if ($number === 0) {
            return 'Zero';
        }

        $ones = [
            '', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine',
            'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen',
            'Seventeen', 'Eighteen', 'Nineteen',
        ];
        $tens = [
            '', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety',
        ];

        $convert = function (int $n) use (&$convert, $ones, $tens): string {
            if ($n < 20) {
                return $ones[$n];
            }
            if ($n < 100) {
                return trim($tens[(int) floor($n / 10)] . ' ' . $ones[$n % 10]);
            }
            if ($n < 1000) {
                return trim($ones[(int) floor($n / 100)] . ' Hundred' . ($n % 100 ? ' ' . $convert($n % 100) : ''));
            }
            if ($n < 100000) {
                return trim($convert((int) floor($n / 1000)) . ' Thousand' . ($n % 1000 ? ' ' . $convert($n % 1000) : ''));
            }
            if ($n < 10000000) {
                return trim($convert((int) floor($n / 100000)) . ' Lakh' . ($n % 100000 ? ' ' . $convert($n % 100000) : ''));
            }

            return trim($convert((int) floor($n / 10000000)) . ' Crore' . ($n % 10000000 ? ' ' . $convert($n % 10000000) : ''));
        };

        return $convert($number);
    }

    /**
     * Generate a Word (.docx) agreement from form data (legacy fallback).
     *
     * @param  array<string, mixed>  $data
     *
     * @throws \Throwable
     */
    public function generateDocx(array $data): string
    {
        $template    = AgreementTemplateModel::contentFor(isset($data['template_id']) ? (int) $data['template_id'] : null);
        $htmlContent = $this->replacePlaceholders($template, $data);

        $phpWord = new PhpWord();
        $phpWord->getSettings()->setUpdateFields(true);

        $section = $phpWord->addSection([
            'orientation'  => 'portrait',
            'pageSizeW'    => 11906,
            'pageSizeH'    => 16838,
            'marginTop'    => 600,
            'marginRight'  => 900,
            'marginBottom' => 600,
            'marginLeft'   => 900,
            'headerHeight' => 720,
            'footerHeight' => 720,
        ]);

        $header = $section->addHeader();
        $header->addText(
            self::DOC_HEADER_TITLE,
            ['bold' => true, 'size' => 9, 'color' => '434343'],
            ['alignment' => Jc::END, 'spaceBefore' => 100, 'spaceAfter' => 240]
        );

        $footer = $section->addFooter();
        $run = $footer->addTextRun(['alignment' => Jc::CENTER]);
        $run->addText('Page ');
        $run->addField('PAGE');
        $run->addText(' of ');
        $run->addField('NUMPAGES');
        $run->addText('.');

        $bodyHtml = trim($htmlContent);
        if ($bodyHtml === '') {
            $section->addText('No agreement content has been set.');
        } else {
            Html::addHtml($section, $this->sanitizeHtmlForWord($bodyHtml), false, false);
        }

        if (!empty($data['show_signature'])) {
            $sigRel = AppSetting::getValue(AppSetting::KEY_AGREEMENT_SIGNATURE_PATH);
            if ($sigRel && Storage::disk('public')->exists($sigRel)) {
                $section->addTextBreak(2);
                $section->addImage(Storage::disk('public')->path($sigRel), [
                    'width'  => 150,
                    'height' => 60,
                ]);
            }
        }

        Storage::disk('public')->makeDirectory('agreements');

        $slug         = \Illuminate\Support\Str::slug((string) ($data['name'] ?? 'agreement')) ?: 'agreement';
        $filename     = 'agreement_' . $slug . '_' . time() . '_' . uniqid() . '.docx';
        $relativePath = 'agreements/' . $filename;

        $tmp    = tempnam(sys_get_temp_dir(), 'agr') . '.docx';
        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($tmp);

        Storage::disk('public')->put($relativePath, file_get_contents($tmp));
        @unlink($tmp);

        return $relativePath;
    }

    /**
     * Make editor HTML safe/compatible for PhpWord's HTML reader.
     */
    private function sanitizeHtmlForWord(string $html): string
    {
        $voidTags = ['br', 'hr', 'img', 'input', 'col', 'area', 'base', 'link', 'meta', 'source', 'wbr', 'embed'];
        foreach ($voidTags as $tag) {
            $html = preg_replace_callback(
                '/<' . $tag . '\b([^>]*?)(\/?)>/i',
                function ($m) use ($tag) {
                    $attrs = rtrim($m[1]);
                    return '<' . $tag . ($attrs !== '' ? ' ' . $attrs : '') . '/>';
                },
                $html
            );
        }

        $html = str_replace(['&nbsp;', '&ndash;', '&mdash;', '&rsquo;', '&lsquo;', '&rdquo;', '&ldquo;'],
                            ['&#160;', '&#8211;', '&#8212;', '&#8217;', '&#8216;', '&#8221;', '&#8220;'],
                            $html);

        if (!preg_match('/<(p|div|h[1-6]|ul|ol|table)\b/i', $html)) {
            $html = '<p>' . $html . '</p>';
        }

        return $html;
    }
}
