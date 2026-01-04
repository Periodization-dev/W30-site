<x-gravity.layout>
    <x-slot:title>Stories</x-slot:title>

    <section class="pt-32 pb-16 bg-gravity-dark text-center">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-gravity.heading level="h1" size="2xl" class="mb-12">Fueled by Data.</x-gravity.heading>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 text-left">
                @foreach($testimonials as $testimonial)
                    <x-gravity.card>
                        <div class="flex items-center gap-4 mb-6">
                            @if($testimonial->avatar_path)
                                <img src="/storage/{{ $testimonial->avatar_path }}" alt="{{ $testimonial->name }}"
                                    class="w-12 h-12 rounded-full object-cover">
                            @else
                                <div
                                    class="w-12 h-12 rounded-full bg-gray-700 flex items-center justify-center text-white font-bold text-lg">
                                    {{ substr($testimonial->name, 0, 1) }}
                                </div>
                            @endif
                            <div>
                                <div class="font-bold text-white">{{ $testimonial->name }}</div>
                                <div class="text-xs text-gravity-accent">{{ $testimonial->role }}</div>
                            </div>
                        </div>
                        <p class="text-gray-300 italic">"{{ $testimonial->content }}"</p>
                    </x-gravity.card>
                @endforeach
            </div>
        </div>
    </section>
</x-gravity.layout>