<x-gravity.layout>
    <x-slot:title>Home</x-slot:title>

    <!-- Hero Section -->
    <section class="relative pt-20 pb-32 overflow-hidden bg-gravity-dark">
        <!-- Background Elements -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full max-w-7xl pointer-events-none">
            <div
                class="absolute top-[10%] left-[10%] w-96 h-96 bg-gravity-accent/10 rounded-full blur-3xl mix-blend-screen animate-pulse duration-1000">
            </div>
            <div
                class="absolute bottom-[10%] right-[10%] w-96 h-96 bg-blue-500/10 rounded-full blur-3xl mix-blend-screen">
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 flex flex-col md:flex-row items-center gap-12">
            <div class="md:w-1/2 text-center md:text-left">
                <div
                    class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/5 border border-white/10 text-xs font-medium text-gravity-accent mb-6">
                    <span class="w-1.5 h-1.5 rounded-full bg-gravity-accent animate-pulse"></span>
                    v4.0 Now Available
                </div>
                <x-gravity.heading level="h1" size="3xl" class="mb-6 leading-tight">
                    Train Smarter.<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-white to-gray-500">Perform
                        Better.</span>
                </x-gravity.heading>
                <x-gravity.text size="lg" class="mb-8 max-w-lg mx-auto md:mx-0">
                    The advanced fitness platform for data-driven athletes. Track periodization, analyze performance,
                    and optimize recovery with AI-powered insights.
                </x-gravity.text>
                <div class="flex flex-col sm:flex-row items-center justify-center md:justify-start gap-4">
                    <div class="flex flex-col gap-2 w-full sm:w-auto">
                        <x-gravity.button href="/download" variant="primary" size="lg" class="w-full sm:w-auto">
                            Start Free Trial
                        </x-gravity.button>
                        <p class="text-[10px] text-center text-gray-500">No credit card required</p>
                    </div>
                </div>

                <div
                    class="mt-12 flex items-center justify-center md:justify-start gap-6 text-gray-500 grayscale opacity-60">
                    <!-- Trust Badges (Placeholders) -->
                    <div class="text-xs font-bold tracking-widest uppercase">Ironman</div>
                    <div class="text-xs font-bold tracking-widest uppercase">CrossFit</div>
                    <div class="text-xs font-bold tracking-widest uppercase">Hyrox</div>
                </div>
            </div>

            <div class="md:w-1/2 relative">
                <!-- App Mockup -->
                <div
                    class="relative w-72 h-[580px] mx-auto bg-gray-900 rounded-[3rem] shadow-2xl border-4 border-gray-800 overflow-hidden transform rotate-[-6deg] hover:rotate-0 transition-transform duration-500">
                    <!-- Screen Content -->
                    <div class="absolute inset-0 bg-gravity-surface flex flex-col">
                        <!-- Header -->
                        <div
                            class="h-14 bg-gravity-dark/50 backdrop-blur flex items-center justify-between px-4 border-b border-white/5">
                            <div class="w-4 h-4 rounded-full bg-white/10"></div>
                            <div class="w-20 h-2 rounded bg-white/10"></div>
                            <div class="w-4 h-4 rounded bg-white/10"></div>
                        </div>
                        <!-- Body -->
                        <div class="p-4 space-y-4">
                            <div
                                class="h-32 rounded-xl bg-gradient-to-br from-gravity-accent to-green-600 p-4 shadow-lg text-gravity-dark">
                                <div class="text-xs font-bold opacity-70 mb-1">ACTIVITY SCORE</div>
                                <div class="text-5xl font-bold tracking-tighter">98</div>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="h-24 rounded-xl bg-white/5 p-3">
                                    <div class="w-6 h-6 rounded bg-blue-500/20 mb-2"></div>
                                    <div class="w-12 h-2 rounded bg-white/10 mb-1"></div>
                                    <div class="w-8 h-2 rounded bg-white/10"></div>
                                </div>
                                <div class="h-24 rounded-xl bg-white/5 p-3">
                                    <div class="w-6 h-6 rounded bg-orange-500/20 mb-2"></div>
                                    <div class="w-12 h-2 rounded bg-white/10 mb-1"></div>
                                    <div class="w-8 h-2 rounded bg-white/10"></div>
                                </div>
                            </div>
                            <!-- Graph Mockup -->
                            <div class="h-40 rounded-xl bg-white/5 p-4 flex items-end justify-between gap-1">
                                @foreach(range(1, 7) as $i)
                                    <div class="w-full bg-white/10 rounded-t-sm hover:bg-gravity-accent transition-colors"
                                        style="height: {{ rand(30, 90) }}%"></div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Floating Elements -->
                <div
                    class="absolute top-20 -right-4 bg-gravity-surface border border-white/10 p-3 rounded-lg shadow-xl animate-bounce duration-[3000ms]">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold">
                            HR</div>
                        <div>
                            <div class="text-xs text-gray-400">Heart Rate</div>
                            <div class="text-sm font-bold text-white">165 BPM</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Value Prop Section -->
    <x-gravity.section>
        <div class="text-center max-w-2xl mx-auto mb-16">
            <x-gravity.heading level="h2" size="2xl" class="mb-4">Everything needed to<br>crush your
                PR.</x-gravity.heading>
            <x-gravity.text>Not just another tracker. A complete engineered system for human
                performance.</x-gravity.text>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <x-gravity.card class="hover:-translate-y-2">
                <div
                    class="w-12 h-12 rounded-lg bg-gravity-accent/10 flex items-center justify-center text-gravity-accent mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <x-gravity.heading level="h3" size="lg" class="mb-2">AI-Driven Insights</x-gravity.heading>
                <x-gravity.text size="sm">Machine learning models that adapt to your fatigue levels and suggest
                    real-time adjustments.</x-gravity.text>
            </x-gravity.card>

            <x-gravity.card class="hover:-translate-y-2">
                <div class="w-12 h-12 rounded-lg bg-blue-500/10 flex items-center justify-center text-blue-500 mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                        </path>
                    </svg>
                </div>
                <x-gravity.heading level="h3" size="lg" class="mb-2">Periodization</x-gravity.heading>
                <x-gravity.text size="sm">Automated macro, meso, and micro-cycles designed by elite coaches to prevent
                    overtraining.</x-gravity.text>
            </x-gravity.card>

            <x-gravity.card class="hover:-translate-y-2">
                <div
                    class="w-12 h-12 rounded-lg bg-orange-500/10 flex items-center justify-center text-orange-500 mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                        </path>
                    </svg>
                </div>
                <x-gravity.heading level="h3" size="lg" class="mb-2">Recovery Metrics</x-gravity.heading>
                <x-gravity.text size="sm">Sync with wearables to track HRV, Sleep, and RHR. Know exactly when to push
                    and when to rest.</x-gravity.text>
            </x-gravity.card>
        </div>
    </x-gravity.section>

    <!-- App Highlight Section -->
    <section class="py-24 bg-white/5 border-y border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center gap-16">
                <div class="md:w-1/2">
                    <div class="grid grid-cols-2 gap-4">
                        <x-gravity.card class="bg-black/40 border-0">
                            <div class="text-3xl font-bold text-white mb-1">150+</div>
                            <div class="text-xs text-gray-500 uppercase tracking-wide">Workout Types</div>
                        </x-gravity.card>
                        <x-gravity.card class="bg-black/40 border-0">
                            <div class="text-3xl font-bold text-white mb-1">99%</div>
                            <div class="text-xs text-gray-500 uppercase tracking-wide">Data Accuracy</div>
                        </x-gravity.card>
                        <x-gravity.card class="bg-black/40 border-0 col-span-2">
                            <div class="text-3xl font-bold text-white mb-1">Zero</div>
                            <div class="text-xs text-gray-500 uppercase tracking-wide">Ads or Tracking Pixels</div>
                        </x-gravity.card>
                    </div>
                </div>
                <div class="md:w-1/2">
                    <x-gravity.heading level="h2" size="xl" class="mb-6">Built for the dedicated.</x-gravity.heading>
                    <x-gravity.text class="mb-8">
                        Whether you are a triathlete, powerlifter, or hybrid athlete, w30.fit adapts to your modality.
                        We support multi-sport tracking, complex intervals, and custom metric definitions.
                    </x-gravity.text>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-start gap-3">
                            <div
                                class="mt-1 w-5 h-5 rounded-full bg-gravity-accent/20 flex items-center justify-center text-gravity-accent text-xs">
                                ✓</div>
                            <span class="text-gray-300">Advanced Power Curve Analysis</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div
                                class="mt-1 w-5 h-5 rounded-full bg-gravity-accent/20 flex items-center justify-center text-gravity-accent text-xs">
                                ✓</div>
                            <span class="text-gray-300">Custom Training Zones (HR, Power, Pace)</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div
                                class="mt-1 w-5 h-5 rounded-full bg-gravity-accent/20 flex items-center justify-center text-gravity-accent text-xs">
                                ✓</div>
                            <span class="text-gray-300">Integration with Strava, Garmin, and Apple Health</span>
                        </li>
                    </ul>
                    <x-gravity.button href="/features" variant="secondary">Explore Features</x-gravity.button>
                </div>
            </div>
        </div>
    </section>

    <!-- Social Proof / CTA -->
    <x-gravity.section class="text-center">
        <x-gravity.heading level="h2" size="2xl" class="mb-8">Ready to evolve?</x-gravity.heading>
        <x-gravity.text class="max-w-xl mx-auto mb-10">
            Join thousands of athletes who trust w30.fit to manage their training load and recovery.
        </x-gravity.text>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <x-gravity.button href="/download" variant="primary" size="lg">Download for iOS</x-gravity.button>
            <x-gravity.button href="/download" variant="ghost" size="lg">Download for Android</x-gravity.button>
        </div>
    </x-gravity.section>

</x-gravity.layout>