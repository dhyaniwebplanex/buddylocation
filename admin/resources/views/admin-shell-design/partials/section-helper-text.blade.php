@php
    $hintCopy = 'Used for appointment reminders';
    $hintSamples = [
        ['id' => 'a', 'title' => 'A · Below', 'note' => 'Always visible under the field', 'mode' => 'below'],
        ['id' => 'b', 'title' => 'B · Tooltip', 'note' => 'Info icon, text on hover or focus', 'mode' => 'tooltip', 'chosen' => true],
        ['id' => 'c', 'title' => 'C · On Focus', 'note' => 'Shows only while the field is focused', 'mode' => 'focus'],
        ['id' => 'd', 'title' => 'D · Section', 'note' => 'One line under the card title, none per field', 'mode' => 'section'],
    ];
    $hintRows = [
        ['key' => 'empty', 'label' => 'Phone', 'value' => '', 'filled' => false, 'error' => false],
        ['key' => 'filled', 'label' => 'Alternate Phone', 'value' => '+91 98765 43210', 'filled' => true, 'error' => false],
        ['key' => 'error', 'label' => 'Office Phone', 'value' => '', 'filled' => false, 'error' => true],
    ];
@endphp

<div class="kit-card" id="kitHelperTextOptions">
    <h3 class="kit-card-title">Helper Text Options</h3>
    <p class="kit-card-sub">B (tooltip) is the chosen default; A, C and D are kept for reference.</p>

    <div class="ds-hint-options-grid">
        @foreach ($hintSamples as $sample)
            <div class="ds-hint-option @if(!empty($sample['chosen'])) is-chosen @endif" data-hint-sample="{{ $sample['id'] }}">
                <p class="ds-hint-option-title">
                    {{ $sample['title'] }}
                    @if(!empty($sample['chosen']))
                        <span class="ds-hint-chosen-badge">Chosen</span>
                    @endif
                </p>
                <p class="ds-hint-option-note">{{ $sample['note'] }}</p>
                @if ($sample['mode'] === 'section')
                    <p class="ds-hint ds-hint-section-line">{{ $hintCopy }}</p>
                @endif

                <div class="ds-hint-option-fields">
                    @foreach ($hintRows as $row)
                        @php
                            $inputId = 'hint-' . $sample['id'] . '-' . $row['key'];
                            $tipId = 'hint-tip-' . $sample['id'] . '-' . $row['key'];
                            $showTooltip = $sample['mode'] === 'tooltip' && !$row['error'];
                            $showBelowHint = $sample['mode'] === 'below' && !$row['error'];
                            $showFocusHint = $sample['mode'] === 'focus' && !$row['error'];
                        @endphp
                        <div class="ds-field ds-field-float @if($row['filled']) is-filled @endif @if($row['error']) is-error @endif @if($showFocusHint) ds-hint-focus-only @endif">
                            <label class="ds-label-float" for="{{ $inputId }}">{{ $row['label'] }}</label>
                            @if ($showTooltip)
                                <span class="ds-hint-tip-anchor">
                                    <span class="ds-hint-tip-wrap">
                                        <button type="button" class="ds-hint-tip-btn" aria-label="More Info" aria-describedby="{{ $tipId }}">
                                            {{-- Lucide Info 14px — matches Rainstream HintTooltip --}}
                                            <svg class="ds-hint-tip-icon" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <circle cx="12" cy="12" r="10"></circle>
                                                <path d="M12 16v-4"></path>
                                                <path d="M12 8h.01"></path>
                                            </svg>
                                        </button>
                                        <span role="tooltip" id="{{ $tipId }}" class="ds-hint-tip-bubble">{{ $hintCopy }}</span>
                                    </span>
                                </span>
                            @endif
                            <input
                                class="ds-input"
                                id="{{ $inputId }}"
                                type="tel"
                                autocomplete="tel"
                                placeholder="+91 98765 43210"
                                @if($row['value'] !== '') value="{{ $row['value'] }}" @endif
                                @if($row['error']) aria-invalid="true" @endif
                            >
                            @if ($showBelowHint || $showFocusHint)
                                <p class="ds-hint ds-hint-inset">{{ $hintCopy }}</p>
                            @endif
                            @if ($row['error'])
                                <span class="ds-error-text" role="alert">This Field Is Required</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>
