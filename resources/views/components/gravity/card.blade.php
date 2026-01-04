@props(['class' => ''])

<div {{ $attributes->merge(['class' => 'bg-gravity-surface/50 backdrop-blur-sm border border-white/5 rounded-2xl p-6 md:p-8 hover:border-white/10 transition-colors duration-300 ' . $class]) }}>
    {{ $slot }}
</div>