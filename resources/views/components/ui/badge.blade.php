{{-- Props: variant (neutral|success|warning|danger, default neutral). Slot: teks label. --}}
@props(['variant' => 'neutral'])
@php
    $styles = [
        'neutral' => 'bg-navy-tint text-muted',
        'success' => 'bg-green-100 text-green-800',
        'warning' => 'bg-amber-100 text-amber-800',
        'danger' => 'bg-red-100 text-brand-dark',
    ][$variant];
@endphp
<span {{ $attributes->class(['inline-flex items-center px-2 py-0.5 text-[11px] font-bold uppercase tracking-wider', $styles]) }}>{{ $slot }}</span>
