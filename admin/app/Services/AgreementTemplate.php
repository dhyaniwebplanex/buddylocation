<?php

namespace App\Services;

/**
 * Holds the default "Leave and License Agreement" body as HTML.
 *
 * This mirrors the official Buddy Location PDF (Rainstream Technologies / Buddy Location)
 * clause-for-clause across 5 distinct pages. Dynamic values use {{token}} placeholders that
 * {@see AgreementService::replacePlaceholders()} fills in at generation time:
 *   {{name}}            Licensee full name
 *   {{address}}         Licensee residential address
 *   {{desk_count}}      Number of dedicated seats
 *   {{total_rent}}      Monthly licence fee (total)
 *   {{total_rent_words}} Monthly licence fee in words
 *   {{single_rent}}     Per-seat licence fee
 *   {{agreement_date}}  Date the agreement is executed
 *   {{start_date}}      Date the term commences
 *   {{signatory_name}}  Licensor's authorised signatory name
 *   {{signature}}       Licensor signature image (when enabled and uploaded)
 */
class AgreementTemplate
{
    /** Licensor (fixed) company details — matches the source PDF. */
    public const LICENSOR_NAME        = 'WebPlanex Infotech';
    public const LICENSOR_SIGNATORY   = 'Mukul Mudliar';
    public const PREMISES_ADDRESS     = 'Shapath-2, 506, Sarkhej - Gandhinagar Hwy, opp. Rajpath Club, near Gordhan Thal, Bodakdev, Ahmedabad, Gujarat 380015';
    public const EXECUTION_CITY       = 'Ahmedabad';

    /**
     * The full default agreement body as HTML matching the reference PDF layout and styling.
     */
    public static function defaultHtml(): string
    {
        $licensor  = self::LICENSOR_NAME;
        $signatory = self::LICENSOR_SIGNATORY;
        $premises  = self::PREMISES_ADDRESS;
        $city      = self::EXECUTION_CITY;

        return <<<HTML
<p>LEAVE AND LICENSE AGREEMENT</p><p>&nbsp;</p>

<p>This Leave and License Agreement (&quot;Agreement&quot;) is made and executed at {$city} on this {{agreement_date}}.</p>

<p>BETWEEN</p>

<p>{$licensor}, a proprietorship concern represented by its authorized representative, {$signatory}, having its office at:<br>
{$premises},<br>
hereinafter referred to as the &quot;Licensor&quot; (which expression shall, unless repugnant to the context, include its successors, legal representatives, and permitted assigns).</p>

<p>AND</p>

<p>{{name}}, residing at:<br>
{{address}}<br>
hereinafter referred to as the &quot;Licensee&quot; (which expression shall, unless repugnant to the context, include his/her successors, legal representatives, and permitted assigns).</p><p>&nbsp;</p>

<p>The Licensor and Licensee are hereinafter collectively referred to as the &quot;Parties&quot; and individually as a &quot;Party.&quot;</p>

<p>WHEREAS</p>

<p>A. The Licensor is lawfully in possession and control of the coworking workspace situated at Shapath-2, 506, Sarkhej - Gandhinagar Hwy, opp. Rajpath Club, near Gordhan Thal, Bodakdev, Ahmedabad, Gujarat 380015, and is competent to permit the use of the said premises.</p>

<p>B. The Licensee has requested the Licensor to provide a dedicated workspace for carrying out business and professional activities.</p>

<p>C. The Licensor has agreed to grant permission to the Licensee to use the said workspace on a leave and license basis, subject to the terms and conditions of this Agreement.</p>

<p>NOW THIS AGREEMENT WITNESSETH AS FOLLOWS:</p>

<div class="page-break"></div>

<p>1. LICENSED PREMISES</p>
<p>The Licensor hereby grants to the Licensee a non-exclusive, non-transferable right to use {{desk_count}} dedicated workspaces/seats at the above-mentioned premises (&ldquo;Licensed Premises&rdquo;) strictly for office/business purposes.</p>

<p>2. NATURE OF AGREEMENT</p>
<p>This Agreement is a Leave and License Agreement and does not create any tenancy, leasehold, or ownership rights in favor of the Licensee.</p>

<p>3. LICENSE FEE</p>
<p>The Licensee shall pay a monthly license fee of ₹{{total_rent}}/- (Rupees {{total_rent_words}} Only), calculated at₹{{single_rent}}/- dedicated seat, plus applicable GST, payable in advance on or before the 10th day of each calendar month.</p>

<p>4. FACILITIES INCLUDE</p>
<p>The License Fee includes the following amenities:<br>
&bull; Tea/Coffee twice per day per person<br>
&bull; High-Speed Wi-Fi Internet<br>
&bull; Electricity Charges<br>
&bull; Power Backup Facility<br>
&bull; Access Control System (Biometric/Access Card)<br>
&bull; 2 Hours Complimentary Conference Room Per Month(Not Carry Forward)<br>
&bull; Limited Printing Facility(Not Carry Forward)</p>

<p><strong>Working Hours</strong><br>
<strong>10:00 AM to 07:00 PM</strong></p>

<p><strong>Closed On</strong><br>
<strong>Sundays and declared company holidays.</strong></p>

<p>5. TERM</p>
<p>This Agreement shall commence from {{start_date}} and shall continue on a monthly basis unless terminated in accordance with this Agreement.</p>

<p>6. LOCK-IN PERIOD</p>
<p>a) If the Licensee uses the Licensed Premises for a bank account, GST registration, or any government-related license, a mandatory lock-in period of 1 year shall apply.<br>
b) In the absence of such usage, no lock-in period shall be applicable.</p>

<p>7. PAYMENT TERMS</p>
<p>&bull; Security Deposit: 1 Month's Rent<br>
&bull; Advance License Fee: 1 Month<br>
&bull; Notice Period: 1 Month prior written notice by either party</p>

<p>8. USE OF PREMISES</p>
<p>The Licensee shall:<br>
a) Use the premises strictly for lawful business purposes</p>

<p>b) Not carry out any illegal, hazardous, or objectionable activities<br>
c) Not make any structural alterations without prior written consent</p>

<p>9. ADDRESS USAGE</p>
<p>The Licensee shall not use the Licensed Premises address for GST, bank accounts, or any government registration.</p>

<p>10. INTERNET &amp; LIABILITY</p>
<p>Any misuse of internet/Wi-Fi or violation of applicable laws shall be the sole responsibility of the Licensee.</p>

<p>11. MAINTENANCE &amp; CONDUCT</p>
<p>The Licensee shall maintain cleanliness, discipline, and adhere to all office rules and professional conduct.</p>

<p>12. INSPECTION RIGHTS</p>
<p>The Licensor shall have the right to inspect the premises at reasonable times with prior intimation.</p>

<p>13. TERMINATION</p>
<p>a) Either Party may terminate this Agreement by giving 1 month&#39;s prior written notice.<br>
b) In case of breach, the Licensor shall have the right to terminate immediately without notice.</p>

<p>14. HANDOVER</p>
<p>Upon termination, the Licensee shall vacate the premises peacefully and clear all outstanding dues.</p>

<p>15. INDEMNITY</p>
<p>The Licensee agrees to indemnify and keep indemnified the Licensor against any loss, damage, claims, or legal liabilities arising out of misuse of the premises.</p>

<p>16. JURISDICTION</p>
<p>This Agreement shall be governed by the laws of India and subject to the jurisdiction of courts at {$city} only.</p>

<p>17. ENTIRE AGREEMENT</p>
<p>This Agreement constitutes the entire understanding between the Parties and supersedes all prior communications.</p>

<p>&nbsp;</p>

<p>Licensor (Authorized)<br>
{{signature}}<br>
Signature: ______________________<br>
Name: {{signatory_name}}</p>

<p>&nbsp;</p>

<p>Licensee (Tenant)<br>
Signature: ______________________<br>
Name: {{name}}</p>

<p>&nbsp;</p>

<p>Date: {{agreement_date}}</p>
HTML;
    }
}
