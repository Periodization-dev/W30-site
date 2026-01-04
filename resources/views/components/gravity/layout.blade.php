<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'w30.fit' }} - Premium Fitness Tracking</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gravity-dark text-gravity-text min-h-screen flex flex-col">
    <!-- Navbar -->
    <nav
        class="fixed w-full z-50 transition-all duration-300 bg-gravity-dark/80 backdrop-blur-md border-b border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <div class="flex-shrink-0">
                    <a href="/" class="flex items-center gap-2">
                        <!-- Logo Placeholder -->
                        <div
                            class="w-8 h-8 rounded bg-gravity-accent flex items-center justify-center font-bold text-gravity-dark">
                            W</div>
                        <span class="font-bold text-xl tracking-tight text-white">w30<span
                                class="text-gravity-accent">.fit</span></span>
                    </a>
                </div>
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-8">
                        <a href="{{ url('/features') }}"
                            class="text-sm font-medium hover:text-gravity-accent transition-colors {{ request()->is('features') ? 'text-white' : 'text-gray-400' }}">Features</a>
                        <a href="{{ url('/how-it-works') }}"
                            class="text-sm font-medium hover:text-gravity-accent transition-colors {{ request()->is('how-it-works') ? 'text-white' : 'text-gray-400' }}">How
                            It Works</a>
                        <a href="{{ url('/pricing') }}"
                            class="text-sm font-medium hover:text-gravity-accent transition-colors {{ request()->is('pricing') ? 'text-white' : 'text-gray-400' }}">Pricing</a>
                        <a href="{{ url('/testimonials') }}"
                            class="text-sm font-medium hover:text-gravity-accent transition-colors {{ request()->is('testimonials') ? 'text-white' : 'text-gray-400' }}">Stories</a>
                        <x-gravity.button href="{{ url('/download') }}" variant="primary" size="sm">Get
                            Started</x-gravity.button>
                    </div>
                </div>
                <!-- Mobile menu button -->
                <div class="-mr-2 flex md:hidden">
                    <button type="button"
                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-white hover:bg-white/10 focus:outline-none"
                        aria-controls="mobile-menu" aria-expanded="false">
                        <span class="sr-only">Open main menu</span>
                        <svg class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow pt-20">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-gravity-surface border-t border-white/5 pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-12">
                <div class="col-span-2 md:col-span-1">
                    <span class="font-bold text-xl tracking-tight text-white">w30<span
                            class="text-gravity-accent">.fit</span></span>
                    <p class="mt-4 text-sm text-gray-400">Premium fitness tracking for athletes who demand more from
                        their data.</p>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-white tracking-wider uppercase mb-4">Product</h3>
                    <ul class="space-y-3">
                        <li><a href="{{ url('/features') }}"
                                class="text-sm text-gray-400 hover:text-gravity-accent transition-colors">Features</a>
                        </li>
                        <li><a href="{{ url('/pricing') }}"
                                class="text-sm text-gray-400 hover:text-gravity-accent transition-colors">Pricing</a>
                        </li>
                        <li><a href="{{ url('/app') }}"
                                class="text-sm text-gray-400 hover:text-gravity-accent transition-colors">Download
                                App</a></li>
                        <li><a href="{{ url('/testimonials') }}"
                                class="text-sm text-gray-400 hover:text-gravity-accent transition-colors">Stories</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-white tracking-wider uppercase mb-4">Company</h3>
                    <ul class="space-y-3">
                        <li><a href="{{ url('/about') }}"
                                class="text-sm text-gray-400 hover:text-gravity-accent transition-colors">About</a></li>
                        <li><a href="{{ url('/contact') }}"
                                class="text-sm text-gray-400 hover:text-gravity-accent transition-colors">Contact</a>
                        </li>
                        <li><a href="{{ url('/legal/privacy') }}"
                                class="text-sm text-gray-400 hover:text-gravity-accent transition-colors">Privacy</a>
                        </li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-white tracking-wider uppercase mb-4">Connect</h3>
                    <div class="flex space-x-4">
                        <!-- Social Placeholders -->
                        <a href="#" class="text-gray-400 hover:text-white"><span class="sr-only">Twitter</span><svg
                                class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84" />
                            </svg></a>
                        <a href="#" class="text-gray-400 hover:text-white"><span class="sr-only">Instagram</span><svg
                                class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd"
                                    d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.468 3.09c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z"
                                    clip-rule="evenodd" />
                            </svg></a>
                    </div>
                </div>
            </div>
            <div class="border-t border-white/5 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-xs text-gray-500">&copy; {{ date('Y') }} w30.fit. All rights reserved.</p>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <a href="{{ url('/legal/terms') }}" class="text-xs text-gray-500 hover:text-white">Terms</a>
                    <a href="{{ url('/legal/privacy') }}" class="text-xs text-gray-500 hover:text-white">Privacy</a>
                </div>
            </div>
        </div>
    </footer>
</body>

</html>