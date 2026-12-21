@props([
    'name',
    'alt' => '',
    'width' => 128,
    'height' => 128,
    'eager' => false,
])
<img
    src="{{ asset('images/icons/' . $name . '.png') }}"
    alt="{{ $alt }}"
    width="{{ $width }}"
    height="{{ $height }}"
    loading="{{ $eager ? 'eager' : 'lazy' }}"
    decoding="async"
    @if ($alt === '') aria-hidden="true" @endif
    {{ $attributes->merge(['class' => 'ev-icon-2d inline-block shrink-0 object-contain select-none']) }}
>
