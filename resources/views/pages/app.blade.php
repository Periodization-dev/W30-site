<x-gravity.layout>
    <x-slot:title>App & Integrations</x-slot:title>

    <div class="relative pt-32 pb-24 bg-gravity-dark overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <x-gravity.heading level="h1" size="2xl" class="mb-6">The Hub of Your Health Data.</x-gravity.heading>
            <x-gravity.text size="lg" class="max-w-2xl mx-auto text-gray-400 mb-12">
                Unified insights from all your devices. We play nice with the hardware you already own.
            </x-gravity.text>
        </div>
    </div>

    <!-- Integrations Grid -->
    <x-gravity.section class="pt-0">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <x-gravity.card
                class="flex flex-col items-center justify-center text-center p-8 bg-white/5 hover:bg-white/10">
                <!-- Icon Placeholder -->
                <div
                    class="w-16 h-16 rounded-full bg-white text-black font-bold flex items-center justify-center text-2xl mb-4">
                    G</div>
                <h3 class="font-bold text-white">Garmin</h3>
            </x-gravity.card>

            <x-gravity.card
                class="flex flex-col items-center justify-center text-center p-8 bg-white/5 hover:bg-white/10">
                <!-- Icon Placeholder -->
                <div
                    class="w-16 h-16 rounded-full bg-black border border-white/20 text-white font-bold flex items-center justify-center text-2xl mb-4">
                    W</div>
                <h3 class="font-bold text-white">Whoop</h3>
            </x-gravity.card>

            <x-gravity.card
                class="flex flex-col items-center justify-center text-center p-8 bg-white/5 hover:bg-white/10">
                <!-- Icon Placeholder -->
                <div
                    class="w-16 h-16 rounded-full bg-orange-600 text-white font-bold flex items-center justify-center text-2xl mb-4">
                    S</div>
                <h3 class="font-bold text-white">Strava</h3>
            </x-gravity.card>

            <x-gravity.card
                class="flex flex-col items-center justify-center text-center p-8 bg-white/5 hover:bg-white/10">
                <!-- Icon Placeholder -->
                <div
                    class="w-16 h-16 rounded-full bg-white text-red-500 font-bold flex items-center justify-center text-2xl mb-4">
                    +</div>
                <h3 class="font-bold text-white">Apple Health</h3>
            </x-gravity.card>
        </div>
    </x-gravity.section>

    <!-- Mobile Feature Highlight -->
    <x-gravity.section class="border-t border-white/5">
        <div class="flex flex-col md:flex-row items-center gap-16">
            <div class="md:w-1/2">
                <x-gravity.heading level="h2" size="xl" class="mb-4">Pocket-Sized Power.</x-gravity.heading>
                <x-gravity.text class="mb-8">
                    The w30.fit mobile app brings desktop-grade analytics to your phone. Check recovery scores, log
                    workouts, and communicate with your coach on the go.
                </x-gravity.text>
                <div class="flex flex-col gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-lg bg-white/10 flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-white">Offline Mode</h4>
                            <p class="text-sm text-gray-500">Access your training plan anywhere, even without signal.
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-lg bg-white/10 flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-white">Smart Notifications</h4>
                            <p class="text-sm text-gray-500">Get alerts only when it matters—like when your recovery is
                                critically low.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="md:w-1/2 relative">
                <!-- Phone Mockup Container -->
                <div
                    class="w-72 h-[580px] mx-auto bg-gray-900 rounded-[3rem] shadow-2xl border-4 border-gray-800 overflow-hidden">
                    <div class="h-full w-full bg-gravity-surface p-4 pt-12 text-center">
                        <div class="w-16 h-16 rounded-full bg-white/10 mx-auto mb-4 animate-pulse"></div>
                        <div class="h-4 w-32 bg-white/10 mx-auto rounded mb-2"></div>
                        <div class="h-2 w-24 bg-white/10 mx-auto rounded mb-8"></div>
                        <div class="space-y-3 text-left">
                            <div class="h-16 bg-white/5 rounded-lg p-3"></div>
                            <div class="h-16 bg-white/5 rounded-lg p-3"></div>
                            <div class="h-16 bg-white/5 rounded-lg p-3"></div>
                            <div class="h-16 bg-white/5 rounded-lg p-3"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-gravity.section>
</x-gravity.layout>