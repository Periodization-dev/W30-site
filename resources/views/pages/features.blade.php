<x-gravity.layout>
    <x-slot:title>Features</x-slot:title>

    <!-- Header -->
    <section class="pt-32 pb-16 bg-gravity-dark relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <x-gravity.heading level="h1" size="2xl" class="mb-6">Engineered for Performance.</x-gravity.heading>
            <x-gravity.text size="lg" class="max-w-2xl mx-auto text-gray-400">
                Every feature in w30.fit is designed to help you train with purpose and precision. No fluff, just
                metrics that matter.
            </x-gravity.text>
        </div>
        <!-- Background Gradient -->
        <div
            class="absolute top-0 left-0 w-full h-full bg-gradient-to-b from-gravity-surface/0 via-gravity-surface/0 to-gravity-dark pointer-events-none">
        </div>
    </section>

    <!-- Feature 1: Periodization -->
    <x-gravity.section class="border-t border-white/5">
        <div class="flex flex-col md:flex-row items-center gap-16">
            <div class="md:w-1/2 order-2 md:order-1">
                <!-- Mockup Placeholder -->
                <div
                    class="aspect-square rounded-3xl bg-gradient-to-tr from-gray-900 to-gray-800 border border-white/5 p-8 relative overflow-hidden group">
                    <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20">
                    </div>
                    <!-- UI Elements -->
                    <div class="space-y-4">
                        <div class="h-8 w-1/3 bg-white/10 rounded animate-pulse"></div>
                        <div class="h-32 w-full bg-gravity-accent/10 rounded-xl border border-gravity-accent/20 p-4">
                            <div class="h-full w-full flex items-end gap-2">
                                <div class="w-full bg-gravity-accent/40 h-[40%] rounded-sm"></div>
                                <div class="w-full bg-gravity-accent/60 h-[60%] rounded-sm"></div>
                                <div class="w-full bg-gravity-accent h-[80%] rounded-sm shadow-[0_0_10px_#ccff00]">
                                </div>
                                <div class="w-full bg-gravity-accent/50 h-[50%] rounded-sm"></div>
                            </div>
                        </div>
                        <div class="h-4 w-2/3 bg-white/5 rounded"></div>
                        <div class="h-4 w-1/2 bg-white/5 rounded"></div>
                    </div>
                </div>
            </div>
            <div class="md:w-1/2 order-1 md:order-2">
                <div
                    class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/10 border border-blue-500/20 text-xs font-medium text-blue-400 mb-6">
                    Planning
                </div>
                <x-gravity.heading level="h2" size="xl" class="mb-4">Smart Periodization</x-gravity.heading>
                <x-gravity.text class="mb-6">
                    Stop guessing your training load. w30.fit automatically structures your Macocycles based on your
                    race dates and goals.
                </x-gravity.text>
                <ul class="space-y-3 mb-8">
                    <li class="flex items-center gap-3 text-gray-300">
                        <div class="w-1.5 h-1.5 rounded-full bg-blue-500"></div>
                        Progressive Overload Tracking
                    </li>
                    <li class="flex items-center gap-3 text-gray-300">
                        <div class="w-1.5 h-1.5 rounded-full bg-blue-500"></div>
                        Tapering Weeks Calculation
                    </li>
                    <li class="flex items-center gap-3 text-gray-300">
                        <div class="w-1.5 h-1.5 rounded-full bg-blue-500"></div>
                        Deload Suggestions
                    </li>
                </ul>
            </div>
        </div>
    </x-gravity.section>

    <!-- Feature 2: Analytics -->
    <x-gravity.section class="bg-white/5">
        <div class="flex flex-col md:flex-row items-center gap-16">
            <div class="md:w-1/2">
                <div
                    class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-purple-500/10 border border-purple-500/20 text-xs font-medium text-purple-400 mb-6">
                    Analytics
                </div>
                <x-gravity.heading level="h2" size="xl" class="mb-4">Deep Dive Metrics</x-gravity.heading>
                <x-gravity.text class="mb-6">
                    Go beyond distance and pace. Analyze Power, Heart Rate Variability (HRV), and Training Stress Score
                    (TSS) in real-time.
                </x-gravity.text>
                <x-gravity.button variant="secondary" href="/download">View Analytics Demo</x-gravity.button>
            </div>
            <div class="md:w-1/2">
                <!-- Mockup Placeholder -->
                <div
                    class="aspect-video rounded-3xl bg-gray-900 border border-white/5 p-6 relative overflow-hidden shadow-2xl">
                    <div class="flex justify-between items-end h-full gap-2">
                        @foreach(range(1, 12) as $i)
                            <div class="w-full bg-gradient-to-t from-purple-900/50 to-purple-500 rounded-t-md hover:to-purple-300 transition-all duration-300"
                                style="height: {{ rand(20, 90) }}%"></div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </x-gravity.section>

    <!-- Feature 3: Nutrition & Recovery -->
    <x-gravity.section>
        <div class="flex flex-col md:flex-row items-center gap-16">
            <div class="md:w-1/2 order-2 md:order-1">
                <!-- Mockup Placeholder -->
                <div class="grid grid-cols-2 gap-4">
                    <x-gravity.card class="bg-gray-800/50">
                        <div class="text-xs text-orange-400 uppercase font-bold mb-2">Sleep Score</div>
                        <div class="text-4xl font-bold text-white">88</div>
                        <div class="text-xs text-green-400 mt-2">+4% vs 30d avg</div>
                    </x-gravity.card>
                    <x-gravity.card class="bg-gray-800/50">
                        <div class="text-xs text-blue-400 uppercase font-bold mb-2">Hydration</div>
                        <div class="text-4xl font-bold text-white">2.5L</div>
                        <div class="text-xs text-gray-500 mt-2">Target: 3.0L</div>
                    </x-gravity.card>
                    <x-gravity.card class="col-span-2 bg-gray-800/50 flex items-center justify-between">
                        <div>
                            <div class="text-xs text-gray-400 uppercase font-bold">Readiness</div>
                            <div class="text-2xl font-bold text-white">High</div>
                        </div>
                        <div class="h-10 w-10 rounded-full border-4 border-green-500"></div>
                    </x-gravity.card>
                </div>
            </div>
            <div class="md:w-1/2 order-1 md:order-2">
                <div
                    class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-orange-500/10 border border-orange-500/20 text-xs font-medium text-orange-400 mb-6">
                    Recovery
                </div>
                <x-gravity.heading level="h2" size="xl" class="mb-4">Total Human Optimization</x-gravity.heading>
                <x-gravity.text class="mb-6">
                    Training is only what breaks you down. Recovery is what builds you up. Track sleep, nutrition, and
                    stress to find your perfect balance.
                </x-gravity.text>
            </div>
        </div>
    </x-gravity.section>

    <!-- CTA -->
    <x-gravity.section class="text-center pt-0 pb-32">
        <div
            class="bg-gradient-to-r from-gray-900 to-black border border-white/10 rounded-3xl p-12 relative overflow-hidden">
            <div class="absolute inset-0 bg-gravity-accent/5"></div>
            <div class="relative z-10">
                <x-gravity.heading level="h2" size="xl" class="mb-6">Ready to see your data
                    differently?</x-gravity.heading>
                <x-gravity.button href="/download" variant="primary" size="lg">Get the App</x-gravity.button>
            </div>
        </div>
    </x-gravity.section>

</x-gravity.layout>