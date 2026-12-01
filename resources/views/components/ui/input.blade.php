{{-- Props: name (wajib), label, type (default text), value, icon (nama x-ui.icon di awal kolom). Atribut lain (required, autofocus, dll) diteruskan ke input. Gaya mengikuti template form admin. --}}
@props(['name', 'label' => null, 'type' => 'text', 'value' => null, 'icon' => null])
@php
    $inputClasses = [
        'block w-full rounded-sm border bg-navy-tint py-3 pr-4 text-base text-navy placeholder:text-muted/60 transition-colors focus:outline-none focus-visible:outline-none sm:text-sm',
        $icon ? 'pl-11' : 'pl-4',
        $errors->has($name)
            ? 'border-brand focus:border-brand focus:ring-1 focus:ring-brand'
            : 'border-navy/20 hover:border-navy/40 focus:border-navy focus:bg-white focus:ring-1 focus:ring-navy',
    ];
@endphp
<div>
    @if ($label)
        <label for="{{ $name }}" class="text-sm font-semibold text-navy">{{ $label }}</label>
    @endif
    <div class="relative {{ $label ? 'mt-2' : '' }}">
        @if ($icon)
            <x-ui.icon :name="$icon" class="pointer-events-none absolute left-4 top-1/2 size-[1.125rem] -translate-y-1/2 text-muted" />
        @endif
        <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" @if ($value !== null) value="{{ $value }}" @endif
               @if ($errors->has($name)) aria-invalid="true" aria-describedby="{{ $name }}-error" @endif
               {{ $attributes->class($inputClasses) }}>
    </div>
    @error($name)
        <p id="{{ $name }}-error" class="mt-2 flex items-start gap-2 text-sm font-medium text-brand" role="alert">
            <span class="mt-[0.4rem] h-1.5 w-1.5 shrink-0 bg-brand" aria-hidden="true"></span>{{ $message }}
        </p>
    @enderror
</div>
