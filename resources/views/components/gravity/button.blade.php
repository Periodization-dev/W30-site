@props(['variant' => 'primary', 'size' => 'md', 'href' => null])

@php
    $baseClasses = 'inline-flex items-center justify-center font-bold tracking-tight rounded-full transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gravity-dark focus:ring-gravity-accent disabled:opacity-50 disabled:cursor-not-allowed';

    $variants = [
        'primary' => 'bg-gravity-accent text-gravity-dark hover:bg-white hover:text-gravity-dark shadow-[0_0_15px_rgba(204,255,0,0.3)] hover:shadow-[0_0_20px_rgba(255,255,255,0.4)]',
        'secondary' => 'bg-transparent border border-white/20 text-white hover:border-gravity-accent hover:text-gravity-accent',
        'ghost' => 'bg-transparent text-gray-400 hover:text-white hover:bg-white/5',
        'danger' => 'bg-red-600 text-white hover:bg-red-700',
    ];

    $sizes = [
        'sm' => 'h-9 px-4 text-xs',
        'md' => 'h-11 px-6 text-sm',
        'lg' => 'h-14 px-8 text-base',
    ];

    $classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['primary']) . ' ' . ($sizes[$size] ?? $sizes['md']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif