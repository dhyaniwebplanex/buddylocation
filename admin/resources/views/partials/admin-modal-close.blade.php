{{-- Design Kit Lucide-style X (matches admin-shell-design ds-modal-close). --}}
@php
    $onclick = $onclick ?? '';
    $ariaLabel = $ariaLabel ?? 'Close';
@endphp
<button
    type="button"
    class="modal-close"
    @if ($onclick !== '') onclick="{{ $onclick }}" @endif
    aria-label="{{ $ariaLabel }}"
>
    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
</button>
