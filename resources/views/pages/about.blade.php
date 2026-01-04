<x-gravity.layout>
    <x-slot:title>About Us</x-slot:title>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 overflow-hidden bg-gravity-dark">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(204,255,0,0.1),transparent_50%)]">
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <x-gravity.heading level="h1" size="2xl" class="mb-6">
                Redefining Human Performance.
            </x-gravity.heading>
            <x-gravity.text size="xl" class="max-w-3xl mx-auto text-gray-300 mb-10">
                Data-driven training shouldn't be reserved for pros. We're democratizing elite sports science.
            </x-gravity.text>
        </div>
    </section>

    <!-- Mission Section -->
    <x-gravity.section class="bg-gravity-surface/50">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div>
                <x-gravity.heading level="h2" size="xl" class="mb-6">Our Mission</x-gravity.heading>
                <x-gravity.text class="mb-6">
                    At w30.fit, we believe that every athlete deserves to know exactly what their body needs. Not
                    generic advice, but hyper-personalized insights derived from your own physiological data.
                </x-gravity.text>
                <x-gravity.text>
                    We built w30.fit to bridge the gap between raw data and actionable advice. Whether you're training
                    for your first 5K or qualifying for Kona, our AI engine adapts to you.
                </x-gravity.text>
            </div>
            <div class="relative">
                <div
                    class="aspect-video rounded-3xl overflow-hidden bg-white/5 border border-white/10 flex items-center justify-center">
                    <!-- Placeholder for Team/Office Image -->
                    <span class="text-gray-500 font-mono text-sm">[Team Photo Placeholder]</span>
                </div>
                <!-- Decorative element -->
                <div class="absolute -bottom-6 -right-6 w-24 h-24 bg-gravity-accent/20 rounded-full blur-2xl"></div>
            </div>
        </div>
    </x-gravity.section>

    <!-- Values Section -->
    <x-gravity.section>
        <div class="text-center mb-16">
            <x-gravity.heading level="h2" size="xl" class="mb-4">Our Values</x-gravity.heading>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <x-gravity.card>
                <div
                    class="w-12 h-12 rounded-full bg-gravity-accent/10 flex items-center justify-center mb-6 text-gravity-accent">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">Science First</h3>
                <p class="text-gray-400 text-sm">We don't follow trends. We follow physiology. Every feature is backed
                    by peer-reviewed research.</p>
            </x-gravity.card>

            <x-gravity.card>
                <div
                    class="w-12 h-12 rounded-full bg-gravity-accent/10 flex items-center justify-center mb-6 text-gravity-accent">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">Relentless Progress</h3>
                <p class="text-gray-400 text-sm">Just like our users, we are constantly iterating and improving.
                    Stagnation is the enemy.</p>
            </x-gravity.card>

            <x-gravity.card>
                <div
                    class="w-12 h-12 rounded-full bg-gravity-accent/10 flex items-center justify-center mb-6 text-gravity-accent">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">Community Driven</h3>
                <p class="text-gray-400 text-sm">We listen to our athletes. Your feedback shapes our roadmap directly.
                </p>
            </x-gravity.card>
        </div>
    </x-gravity.section>

    <!-- Join Us Section -->
    <section class="py-20 text-center">
        <div class="max-w-4xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-white mb-6">Join the Revolution</h2>
            <p class="text-gray-400 mb-8 max-w-2xl mx-auto">
                Ready to take control of your training? Join thousands of athletes who trust w30.fit.
            </p>
            <x-gravity.button href="/download" variant="primary" size="lg">Start Your Journey</x-gravity.button>
        </div>
    </section>

</x-gravity.layout>