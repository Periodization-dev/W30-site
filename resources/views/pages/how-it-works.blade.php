<x-gravity.layout>
    <x-slot:title>How It Works</x-slot:title>

    <section class="pt-32 pb-24 bg-gravity-dark">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <x-gravity.heading level="h1" size="2xl" class="mb-6">The Cycle of Performance</x-gravity.heading>
            <x-gravity.text size="lg" class="max-w-2xl mx-auto text-gray-400">
                Data collection is just the start. We turn your metrics into actionable daily guidance.
            </x-gravity.text>
        </div>
    </section>

    <!-- Step 1 -->
    <x-gravity.section class="border-t border-white/5">
        <div class="flex flex-col md:flex-row items-center gap-16">
            <div class="md:w-1/2 flex justify-center">
                <div class="relative w-64 h-64 flex items-center justify-center">
                    <div class="absolute inset-0 bg-gravity-accent/20 rounded-full blur-3xl animate-pulse"></div>
                    <div
                        class="relative z-10 w-full h-full bg-white/5 rounded-full flex items-center justify-center border border-white/10">
                        <svg class="w-24 h-24 text-gravity-accent" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="md:w-1/2">
                <div class="text-gravity-accent font-bold text-lg mb-2">01</div>
                <x-gravity.heading level="h2" size="xl" class="mb-4">Sync Your Data</x-gravity.heading>
                <x-gravity.text>
                    Connect your Garmin, Apple Watch, or Whoop. We automatically pull historical data to establish your
                    baseline fitness and fatigue levels.
                </x-gravity.text>
            </div>
        </div>
    </x-gravity.section>

    <!-- Step 2 -->
    <x-gravity.section class="bg-white/5">
        <div class="flex flex-col md:flex-row items-center gap-16">
            <div class="md:w-1/2 order-2 md:order-1">
                <div class="text-gravity-accent font-bold text-lg mb-2">02</div>
                <x-gravity.heading level="h2" size="xl" class="mb-4">Analyze & Plan</x-gravity.heading>
                <x-gravity.text>
                    Our algorithm builds a custom periodization plan. It adjusts daily based on your HRV and sleep
                    scores—pushing you when you're ready, holding you back when you're not.
                </x-gravity.text>
            </div>
            <div class="md:w-1/2 flex justify-center order-1 md:order-2">
                <div class="relative w-64 h-64 flex items-center justify-center">
                    <div class="absolute inset-0 bg-blue-500/20 rounded-full blur-3xl animate-pulse delay-75"></div>
                    <div
                        class="relative z-10 w-full h-full bg-white/5 rounded-full flex items-center justify-center border border-white/10">
                        <svg class="w-24 h-24 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </x-gravity.section>

    <!-- Step 3 -->
    <x-gravity.section>
        <div class="flex flex-col md:flex-row items-center gap-16">
            <div class="md:w-1/2 flex justify-center">
                <div class="relative w-64 h-64 flex items-center justify-center">
                    <div class="absolute inset-0 bg-orange-500/20 rounded-full blur-3xl animate-pulse delay-150"></div>
                    <div
                        class="relative z-10 w-full h-full bg-white/5 rounded-full flex items-center justify-center border border-white/10">
                        <svg class="w-24 h-24 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="md:w-1/2">
                <div class="text-gravity-accent font-bold text-lg mb-2">03</div>
                <x-gravity.heading level="h2" size="xl" class="mb-4">Execute & Adapt</x-gravity.heading>
                <x-gravity.text>
                    Follow the daily prescription. Log your perceived exertion (RPE). We re-calculate your trajectory
                    after every session to ensure peak performance on race day.
                </x-gravity.text>
            </div>
        </div>
    </x-gravity.section>

    <x-gravity.section class="text-center pt-0 pb-32">
        <x-gravity.heading level="h2" size="xl" class="mb-8">Stop training blind.</x-gravity.heading>
        <x-gravity.button href="/download" variant="primary" size="lg">Start Your Journey</x-gravity.button>
    </x-gravity.section>
</x-gravity.layout>