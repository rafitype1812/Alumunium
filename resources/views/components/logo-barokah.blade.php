@props(['size' => 'md'])

@php
    $dimensions = match ($size) {
        'sm' => 'h-9 w-9',
        'lg' => 'h-14 w-14',
        default => 'h-10 w-10',
    };
@endphp

<svg {{ $attributes->merge(['class' => $dimensions.' shrink-0']) }} viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <circle cx="50" cy="50" r="46" fill="#FFFFFF" stroke="#1D4ED8" stroke-width="4" />
    <circle cx="50" cy="50" r="36" fill="#EFF6FF" stroke="#1E40AF" stroke-width="2" />
    <path d="M24 44L50 24L76 44" stroke="#1D4ED8" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round" />
    <path d="M31 41V70H69V41" stroke="#1D4ED8" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" />
    <text x="50" y="61" text-anchor="middle" fill="#1E3A8A" font-family="ui-sans-serif, system-ui, sans-serif" font-weight="800" font-size="22" letter-spacing="-1">BA</text>
</svg>
