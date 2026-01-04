<x-gravity.layout>
    <x-slot:title>Pricing</x-slot:title>

    <section class="pt-32 pb-16 bg-gravity-dark text-center">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-gravity.heading level="h1" size="2xl" class="mb-6">Invest in your performance.</x-gravity.heading>
            <x-gravity.text size="lg" class="max-w-2xl mx-auto text-gray-400 mb-12">
                Simple, transparent pricing. No hidden fees. Cancel anytime.
            </x-gravity.text>

            <!-- Toggle (Visual Only) -->
            <div class="flex items-center justify-center gap-4 mb-16">
                <span class="text-white font-medium">Monthly</span>
                <div class="w-14 h-8 rounded-full bg-white/10 relative cursor-pointer">
                    <div class="absolute left-1 top-1 w-6 h-6 rounded-full bg-gravity-accent shadow-sm"></div>
                </div>
                <span class="text-gray-500 font-medium">Yearly <span
                        class="text-xs text-gravity-accent bg-gravity-accent/10 px-2 py-0.5 rounded-full ml-1">-20%</span></span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
                @foreach($plans as $plan)
                    <div
                        class="relative rounded-3xl p-8 flex flex-col transition-colors {{ $plan->is_featured ? 'bg-gravity-surface border-2 border-gravity-accent transform md:-translate-y-4 shadow-[0_0_30px_rgba(204,255,0,0.1)]' : 'bg-white/5 border border-white/5 hover:border-white/10' }}">

                        @if($plan->is_featured)
                            <div
                                class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-gravity-accent text-gravity-dark text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">
                                Most Popular
                            </div>
                        @endif

                        <div class="mb-6">
                            <div class="text-lg font-medium text-white mb-2">{{ $plan->name }}</div>
                            <div class="text-4xl font-bold text-white mb-1">${{ number_format($plan->price, 0) }}<span
                                    class="text-lg font-normal text-gray-500">/{{ $plan->interval }}</span></div>
                            <div class="text-sm text-gray-500">Billed
                                {{ $plan->interval == 'month' ? 'monthly' : 'yearly' }}
                            </div>
                        </div>

                        <ul class="space-y-4 mb-8 flex-grow text-left">
                            @if($plan->features && is_array($plan->features))
                                @foreach($plan->features as $feature)
                                    <li
                                        class="flex items-center gap-3 text-sm {{ $plan->is_featured ? 'text-white' : 'text-gray-300' }}">
                                        <svg class="w-5 h-5 {{ $plan->is_featured ? 'text-gravity-accent' : 'text-gray-500' }}"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7">
                                            </path>
                                        </svg>
                                        {{ $feature }}
                                    </li>
                                @endforeach
                            @endif
                        </ul>

                        <x-gravity.button variant="{{ $plan->is_featured ? 'primary' : 'secondary' }}" size="md"
                            href="/download" class="w-full">
                            {{ $plan->price == 0 ? 'Get Started' : 'Start Trial' }}
                        </x-gravity.button>
                    </div>
                @endforeach
            </div>

            <!-- FAQ Section -->
            <div class="mt-32 max-w-3xl mx-auto text-left">
                <x-gravity.heading level="h2" size="xl" class="mb-12 text-center">Frequently asked
                    questions</x-gravity.heading>

                <div class="space-y-8">
                    @foreach($faqs as $faq)
                        <div>
                            <h3 class="text-lg font-bold text-white mb-2">{{ $faq->question }}</h3>
                            <p class="text-gray-400">{{ $faq->answer }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

</x-gravity.layout>