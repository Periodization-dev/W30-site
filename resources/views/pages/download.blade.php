<x-gravity.layout>
    <x-slot:title>Download</x-slot:title>

    <section class="min-h-[80vh] flex items-center justify-center bg-gravity-dark relative overflow-hidden">
        <!-- Background -->
        <div class="absolute inset-0 pointer-events-none">
            <div
                class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-gravity-accent/5 rounded-full blur-[100px]">
            </div>
        </div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <x-gravity.heading level="h1" size="3xl" class="mb-8">Start your training block.</x-gravity.heading>
            <x-gravity.text size="lg" class="max-w-xl mx-auto mb-12 text-gray-400">
                Download w30.fit today and get 14 days of Pro features for free. No commitment.
            </x-gravity.text>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
                @forelse($downloadLinks as $link)
                    <a href="{{ $link->url }}" target="_blank" x-data="{ hover: false }" @mouseenter="hover = true"
                        @mouseleave="hover = false"
                        :style="hover ? 
                                'background-color: {{ $link->button_hover_bg_color ?? $link->button_bg_color ?? 'transparent' }}; color: {{ $link->button_hover_text_color ?? $link->button_text_color ?? '#ffffff' }};' : 
                                'background-color: {{ $link->button_bg_color ?? 'transparent' }}; color: {{ $link->button_text_color ?? '#ffffff' }};'"
                        class="group flex items-center gap-4 border border-white/10 px-6 py-4 rounded-xl transition-all duration-200 w-full sm:w-auto min-w-[200px]">
                        @if($link->icon_path === 'apple')
                            <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M17.5 12.65c-.01-2.9 2.37-4.3 2.5-4.34-1.37-2-3.5-2.28-4.24-2.31-1.81-.19-3.55 1.05-4.47 1.05-.92 0-2.35-.98-3.92-.95-2.02.03-3.88 1.17-4.91 2.97-2.12 3.66-.55 9.07 1.51 12.06 1.01 1.45 2.21 3.09 3.79 3.03 1.52-.06 2.09-.98 3.93-.98 1.83 0 2.35.98 3.96.94 1.63-.04 2.66-1.48 3.66-2.94 1.14-1.63 1.61-3.23 1.62-3.32-.05-.03-3.11-1.18-3.41-5.26zM13.43 4.67c.83-1.02 1.39-2.42 1.25-3.83-1.2.05-2.65.8-3.51 1.81-.76.88-1.43 2.31-1.25 3.67 1.34.1 2.7-.63 3.51-1.65z" />
                            </svg>
                        @elseif($link->icon_path === 'android')
                            <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M3,20.5V3.5C3,2.91 3.34,2.39 3.84,2.15L13.69,12L3.84,21.85C3.34,21.6 3,21.09 3,20.5M16.81,15.12L6.05,21.34L14.54,12.85L16.81,15.12M20.3,13.11L21.41,12.47C21.78,12.26 22,11.89 22,11.5C22,11.1 21.78,10.73 21.41,10.53L20.3,9.88L17.55,11.5L20.3,13.11M16.81,8.88L14.54,11.15L6.05,2.66L16.81,8.88Z" />
                            </svg>
                        @else
                            <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M5 20h14v-2H5v2zM19 9h-4V3H9v6H5l7 7 7-7z" />
                            </svg>
                        @endif
                        <div class="text-left">
                            <div class="text-xs opacity-80">{{ $link->lead_in_text ?? 'Download on' }}</div>
                            <div class="text-lg font-bold leading-none">{{ $link->platform_name }}</div>
                        </div>
                    </a>
                @empty
                    <div class="text-gray-500">Links coming soon.</div>
                @endforelse
            </div>

            @if ($downloadLinks->isNotEmpty())
                <div class="mt-16 pt-8 border-t border-white/5">
                    <div class="flex flex-wrap items-center justify-center gap-8 text-sm text-gray-500">
                        @foreach ($downloadLinks as $link)
                            @if ($link->version)
                                <span class="flex items-center gap-2">
                                    <div class="w-2 h-2 rounded-full {{ $loop->first ? 'bg-gravity-accent' : 'bg-gray-600' }}">
                                    </div>
                                    {{ $link->platform_name }}: {{ $link->version }}
                                </span>
                            @endif
                        @endforeach
                        @if ($downloadLinks->first()->updated_at)
                            <span>Updated: {{ $downloadLinks->first()->updated_at->format('M d, Y') }}</span>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-gravity.layout>