@props(['size' => 'md', 'color' => 'muted', 'class' => ''])

@php
    $sizes = [
        'lg' => 'text-lg md:text-xl leading-relaxed',
        'md' => 'text-base leading-relaxed',
        'sm' => 'text-sm leading-relaxed',
        'xs' => 'text-xs',
    ];

    $colors = [
        'white' => 'text-white',
        'muted' => 'text-gravity-text-muted',
        'accent' => 'text-gravity-accent',
        'dark' => 'text-gravity-dark',
    ];

    $baseClass = $sizes[$size] ?? $sizes['md'];
    $colorClass = $colors[$color] ?? $colors['muted'];
@endphp

<p {{ $attributes->merge(['class' => $baseClass . ' ' . $colorClass . ' ' . $class]) }}>
    {{ $slot }}
</p>