@php
    $isDepositReceipt = ($transaction?->type === \App\Models\Transaction::TYPE_DEPOSIT);
    $documentTitle = $isDepositReceipt ? 'Deposit Receipt' : 'Tax Invoice';
@endphp<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $documentTitle }} {{ $invoice->invoice_number }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #111;
            margin: 0;
            padding: 24px;
        }
        .header {
            width: 100%;
            border-bottom: 2px solid #1e3a5f;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }
        .header td { vertical-align: top; }
        .title {
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 0.04em;
            color: #1e3a5f;
            text-align: right;
        }
        .muted { color: #555; }
        .section-title {
            font-weight: bold;
            font-size: 11px;
            line-height: 1.3;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #1e3a5f;
            margin: 0;
            min-height: 14px;
        }
        /* DomPDF: borders on same-row tds stretch to equal height. */
        table.meta {
            width: 100%;
            margin-bottom: 14px;
            border-collapse: separate;
            border-spacing: 12px 0;
        }
        table.meta td {
            width: 50%;
            vertical-align: top;
            padding: 0;
        }
        table.meta tr.meta-headings td {
            vertical-align: bottom;
            padding-bottom: 6px;
        }
        table.meta tr.meta-boxes td.box {
            border: 1px solid #d1d5db;
            padding: 12px 14px;
            vertical-align: top;
        }
        table.lines {
            width: 100%;
            border-collapse: collapse;
            margin: 16px 0 10px;
        }
        table.lines th, table.lines td {
            border: 1px solid #d1d5db;
            padding: 7px 8px;
            text-align: left;
        }
        table.lines th {
            background: #f3f4f6;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        table.lines .num { text-align: right; white-space: nowrap; }
        table.totals {
            width: 280px;
            margin-left: auto;
            border-collapse: collapse;
        }
        table.totals td {
            padding: 5px 8px;
            border: 1px solid #d1d5db;
        }
        table.totals td.label { text-align: left; }
        table.totals td.num { text-align: right; }
        table.totals tr.grand td {
            font-weight: bold;
            background: #f3f4f6;
        }
        .words {
            margin-top: 14px;
            padding: 8px 10px;
            border: 1px solid #d1d5db;
            background: #fafafa;
        }
        .footer {
            margin-top: 28px;
            width: 100%;
        }
        .footer td { vertical-align: bottom; }
        .page-note {
            position: fixed;
            bottom: 24px;
            left: 24px;
            font-size: 11px;
            color: #555;
        }
        .sign {
            text-align: center;
            padding-top: 24px;
            width: 45%;
        }
        .sign-for {
            display: block;
            margin-bottom: 6px;
        }
        .sign-box {
            text-align: center;
            min-height: 64px;
            margin: 0 auto 6px;
        }
        .sign-img {
            display: block;
            margin: 0 auto;
            max-height: 56px;
            max-width: 160px;
        }
        .sign-label {
            display: block;
            text-align: center;
            font-weight: bold;
        }
        .logo {
            max-height: 48px;
            max-width: 160px;
        }
    </style>
</head>
<body>
@php
    $period = '';
    if ($transaction?->period_start) {
        $from = \Carbon\Carbon::parse($transaction->period_start)->format('d M Y');
        $to = $transaction->period_end
            ? \Carbon\Carbon::parse($transaction->period_end)->format('d M Y')
            : 'open';
        $period = $from.' – '.$to;
    }
    $deskQty = (int) ($invoice->desk_count ?: 1);
    $serviceLabel = ($transaction?->type === \App\Models\Transaction::TYPE_DEPOSIT)
        ? 'Coworking space deposit'
        : 'Coworking space rent';
@endphp

    <table class="header">
        <tr>
            <td style="width: 55%;">
                @if(!empty($logoPath) && is_file($logoPath) && !str_ends_with(strtolower($logoPath), '.svg'))
                    <img class="logo" src="{{ $logoPath }}" alt="Logo">
                @endif
                <div style="font-size: 14px; font-weight: bold; margin-top: 4px;">{{ $invoice->supplier_name }}</div>
                <div class="muted" style="white-space: pre-line; margin-top: 4px;">{{ $invoice->supplier_address }}</div>
                <div style="margin-top: 6px;">
                    <strong>GSTIN:</strong> {{ $invoice->supplier_gstin }}
                    @if($invoice->supplier_email)
                        <br><strong>Email:</strong> {{ $invoice->supplier_email }}
                    @endif
                </div>
            </td>
            <td style="width: 45%;">
                <div class="title">{{ strtoupper($documentTitle) }}</div>
                <div style="text-align: right; margin-top: 10px; line-height: 1.6;">
                    <div><strong>Invoice No:</strong> {{ $invoice->invoice_number }}</div>
                    <div><strong>Invoice Date:</strong> {{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d M Y') }}</div>
                    <div><strong>Place of Supply:</strong> {{ $invoice->place_of_supply_state }} ({{ $invoice->place_of_supply_code }})</div>
                    @php
                        $invoiceStatusLabel = $statusLabel
                            ?? (isset($transaction) && filled($transaction->status ?? null)
                                ? ucfirst(strtolower((string) $transaction->status))
                                : null);
                    @endphp
                    @if(filled($invoiceStatusLabel))
                        <div><strong>Status:</strong> {{ $invoiceStatusLabel }}</div>
                    @endif
                </div>
            </td>
        </tr>
    </table>

    <table class="meta">
        <tr class="meta-headings">
            <td><div class="section-title">Bill To</div></td>
            <td><div class="section-title section-title--spacer">&nbsp;</div></td>
        </tr>
        <tr class="meta-boxes">
            <td class="box">
                <div><strong>Name:</strong> {{ $invoice->buyer_name }}</div>
                @if($invoice->buyer_address)
                    <div style="white-space: pre-line; margin-top: 6px;"><strong>Address:</strong> {{ $invoice->buyer_address }}</div>
                @endif
                <div style="margin-top: 8px;">
                    @php
                        $showBuyerGst = isset($gstEnabled)
                            ? (bool) $gstEnabled
                            : (bool) ($transaction->gst_enabled ?? false);
                    @endphp
                    @if($showBuyerGst)
                        @if($invoice->buyer_gstin)
                            <strong>GSTIN:</strong> {{ $invoice->buyer_gstin }}<br>
                        @else
                            <span class="muted">GSTIN: — (B2C)</span><br>
                        @endif
                    @endif
                    @if($invoice->buyer_email)
                        <strong>Email:</strong> {{ $invoice->buyer_email }}
                    @endif
                </div>
            </td>
            <td class="box">
                <div>
                    <strong>SAC:</strong> {{ $invoice->sac }}
                    &nbsp;|&nbsp;
                    <strong>Desks:</strong> {{ $deskQty }}
                </div>
                <div style="margin-top: 6px;"><strong>Description:</strong> {{ $serviceLabel }} ({{ $deskQty }} desk{{ $deskQty === 1 ? '' : 's' }})</div>
                @if($period)
                    <div style="margin-top: 6px;"><strong>Period:</strong> {{ $period }}</div>
                @endif
                <div style="margin-top: 6px;"><strong>Tax:</strong> CGST {{ number_format((float) $invoice->cgst_rate, 2) }}% + SGST {{ number_format((float) $invoice->sgst_rate, 2) }}%</div>
            </td>
        </tr>
    </table>

    <table class="lines">
        <thead>
            <tr>
                <th style="width: 6%;">#</th>
                <th style="width: 10%;" class="num">Desks</th>
                <th style="width: 16%;" class="num">Rate (₹)</th>
                <th style="width: 17%;" class="num">Taxable (₹)</th>
                <th style="width: 17%;" class="num">CGST (₹)</th>
                <th style="width: 17%;" class="num">SGST (₹)</th>
                <th style="width: 17%;" class="num">Total (₹)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td class="num">{{ (int) ($invoice->desk_count ?: 1) }}</td>
                <td class="num">{{ number_format((float) ($invoice->unit_rate ?? $invoice->taxable_amount), 2) }}</td>
                <td class="num">{{ number_format((float) $invoice->taxable_amount, 2) }}</td>
                <td class="num">{{ number_format((float) $invoice->cgst_amount, 2) }}</td>
                <td class="num">{{ number_format((float) $invoice->sgst_amount, 2) }}</td>
                <td class="num">{{ number_format((float) $invoice->total_amount, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td class="label">Taxable amount</td>
            <td class="num">₹ {{ number_format((float) $invoice->taxable_amount, 2) }}</td>
        </tr>
        <tr>
            <td class="label">CGST @ {{ number_format((float) $invoice->cgst_rate, 2) }}%</td>
            <td class="num">₹ {{ number_format((float) $invoice->cgst_amount, 2) }}</td>
        </tr>
        <tr>
            <td class="label">SGST @ {{ number_format((float) $invoice->sgst_rate, 2) }}%</td>
            <td class="num">₹ {{ number_format((float) $invoice->sgst_amount, 2) }}</td>
        </tr>
        <tr>
            <td class="label">IGST</td>
            <td class="num">₹ {{ number_format((float) $invoice->igst_amount, 2) }}</td>
        </tr>
        <tr class="grand">
            <td class="label">Grand total</td>
            <td class="num">₹ {{ number_format((float) $invoice->total_amount, 2) }}</td>
        </tr>
    </table>

    <div class="words">
        <strong>Amount in words:</strong> {{ $amountInWords }}
    </div>

    <table class="footer">
        <tr>
            <td style="width: 55%;">&nbsp;</td>
            <td class="sign">
                @if(($showSignature ?? true))
                    <span class="sign-for">For {{ $invoice->supplier_name }}</span>
                    <div class="sign-box">
                        @if(!empty($signaturePath) && is_file($signaturePath))
                            <img class="sign-img" src="{{ $signaturePath }}" alt="Authorised Signatory">
                        @else
                            &nbsp;
                        @endif
                    </div>
                    <span class="sign-label">Authorised Signatory</span>
                @else
                    &nbsp;
                @endif
            </td>
        </tr>
    </table>

    <div class="page-note muted">This is a computer-generated {{ strtolower($documentTitle) }}.</div>
</body>
</html>
