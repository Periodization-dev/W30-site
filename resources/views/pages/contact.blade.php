<x-gravity.layout>
    <x-slot:title>Contact</x-slot:title>

    <div class="relative pt-32 pb-24 bg-gravity-dark overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 flex flex-col md:flex-row gap-16">
            <div class="md:w-1/2">
                <x-gravity.heading level="h1" size="2xl" class="mb-6">Get in touch.</x-gravity.heading>
                <x-gravity.text size="lg" class="text-gray-400 mb-12">
                    Have questions about the app, partnerships, or press inquiries? We're here to help.
                </x-gravity.text>

                <div class="space-y-8">
                    <div>
                        <div class="text-gravity-accent font-bold mb-1">Support</div>
                        <div class="text-white">support@w30.fit</div>
                    </div>
                    <div>
                        <div class="text-gravity-accent font-bold mb-1">Press</div>
                        <div class="text-white">press@w30.fit</div>
                    </div>
                    <div>
                        <div class="text-gravity-accent font-bold mb-1">Headquarters</div>
                        <div class="text-white">
                            123 Performance Way<br>
                            Austin, TX 78701
                        </div>
                    </div>
                </div>
            </div>

            <div class="md:w-1/2">
                <form class="bg-gravity-surface p-8 rounded-3xl border border-white/5 space-y-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-400 mb-2">Name</label>
                        <input type="text" id="name"
                            class="w-full bg-white/5 border border-white/10 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gravity-accent transition-colors"
                            placeholder="Your name">
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-400 mb-2">Email</label>
                        <input type="email" id="email"
                            class="w-full bg-white/5 border border-white/10 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gravity-accent transition-colors"
                            placeholder="you@example.com">
                    </div>
                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-400 mb-2">Message</label>
                        <textarea id="message" rows="4"
                            class="w-full bg-white/5 border border-white/10 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gravity-accent transition-colors"
                            placeholder="How can we help?"></textarea>
                    </div>
                    <x-gravity.button variant="primary" size="lg" class="w-full">Send Message</x-gravity.button>
                </form>
            </div>
        </div>
    </div>
</x-gravity.layout>