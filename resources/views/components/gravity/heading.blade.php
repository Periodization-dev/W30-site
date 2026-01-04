@props(['level' => 'h2', 'size' => 'md', 'color' => 'white', 'class' => ''])

@php
    $tags = [
        'h1' => 'h1',
        'h2' => 'h2',
        'h3' => 'h3',
        'h4' => 'h4',
        'h5' => 'h5',
        'h6' => 'h6',
    ];

    $sizes = [
        '3xl' => 'text-5xl md:text-7xl tracking-tighter font-bold',
        '2xl' => 'text-4xl md:text-6xl tracking-tighter font-bold',
        'xl' => 'text-3xl md:text-5xl tracking-tight font-bold',
        'lg' => 'text-2xl md:text-3xl tracking-tight font-semibold',
        'md' => 'text-xl md:text-2xl tracking-tight font-semibold',
        'sm' => 'text-lg md:text-xl font-semibold',
    ];

    $colors = [
        'white' => 'text-white',
        'accent' => 'text-gravity-accent',
        'dark' => 'text-gravity-dark',
    ];

    $tag = $tags[$level] ?? 'h2';
    $baseClass = $sizes[$size] ?? $sizes['md'];
    $colorClass = $colors[$color] ?? $colors['white'];
@endphp

<{{ $tag }} {{ $attributes->merge(['class' => $baseClass . ' ' . $colorClass . ' ' . $class]) }}>
    {{ $slot }}
</{{ $tag }}>