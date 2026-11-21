@props([
    'href' => '/',
    'size' => 'md',
    'showText' => true,
    'variant' => 'color', // 'color' or 'white'
])

@php
    $height = match($size) {
        'sm' => 'h-6',
        'lg' => 'h-10',
        default => 'h-8',
    };

    if ($showText) {
        $imageSrc = $variant === 'white' 
            ? asset('images/kirimcepat-logo-white.png') 
            : asset('images/kirimcepat-logo.png');
    } else {
        $imageSrc = $variant === 'white' 
            ? asset('images/kirimcepat-icon-white.png') 
            : asset('images/kirimcepat-icon.png');
    }
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'inline-flex items-center select-none transition-opacity hover:opacity-95']) }}>
    <img src="{{ $imageSrc }}" 
         alt="KirimCepat" 
         class="{{ $height }} w-auto object-contain shrink-0" 
         loading="eager" />
</a>
