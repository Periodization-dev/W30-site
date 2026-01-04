@props(['width' => 'max-w-7xl', 'class' => ''])

<section {{ $attributes->merge(['class' => 'py-16 md:py-24 relative overflow-hidden ' . $class]) }}>
    <div class="{{ $width }} mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        {{ $slot }}
    </div>
</section>