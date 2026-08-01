<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', ($settings['business_name'] ?? 'TrueYe Gaming').' | Premium PS5 Gaming Lounge')</title>
    <meta name="description" content="@yield('description', 'Experience next-level gaming at TrueYe Gaming — a premium PS5 gaming lounge. Check real-time slot availability and book your session.')">
    <meta name="theme-color" content="#0a0a0f">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gaming-dark text-slate-200">

    {{-- Navbar --}}
    <header id="site-header" class="fixed top-0 left-0 right-0 z-50 py-5 transition-all duration-500">
        <nav class="container-gaming flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-linear-to-br from-[#006FCE] to-[#00AEEF] flex items-center justify-center transition-transform duration-300 group-hover:scale-105">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 11h4m-2-2v4m7-1h.01M16 10h.01M7.5 4h9a4.5 4.5 0 0 1 4.44 5.25l-1.06 6.36a2.7 2.7 0 0 1-4.94 1L13.5 14.5h-3l-1.44 2.11a2.7 2.7 0 0 1-4.94-1L3.06 9.25A4.5 4.5 0 0 1 7.5 4Z"/></svg>
                </div>
                <span class="font-display text-xl font-bold tracking-wide text-white">TRUEYE<span class="text-[#00AEEF]">.</span></span>
            </a>

            <ul class="hidden md:flex items-center gap-1">
                @foreach (['home' => 'Home', 'games' => 'Games', 'pricing' => 'Pricing', 'about' => 'About', 'contact' => 'Contact'] as $routeName => $label)
                    <li>
                        <a href="{{ route($routeName) }}"
                           class="px-4 py-2 font-display text-[14px] font-semibold uppercase tracking-wide rounded-full transition-all duration-300 {{ request()->routeIs($routeName) ? 'text-white bg-white/10' : 'text-white/55 hover:text-white hover:bg-white/5' }}">
                            {{ $label }}
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="hidden md:flex items-center gap-3">
                <a href="{{ route('booking') }}" class="btn-primary text-sm px-6 py-2.5">Book Now</a>
            </div>

            <button id="mobile-menu-btn" class="md:hidden p-2 text-white/70 hover:text-white transition-colors" aria-label="Toggle menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </nav>

        <div id="mobile-menu" class="hidden md:hidden glass border-t border-white/5">
            <div class="container-gaming py-4 flex flex-col gap-1">
                @foreach (['home' => 'Home', 'games' => 'Games', 'pricing' => 'Pricing', 'about' => 'About', 'contact' => 'Contact'] as $routeName => $label)
                    <a href="{{ route($routeName) }}"
                       class="px-4 py-3 font-display text-sm font-semibold uppercase tracking-wide rounded-lg transition-all {{ request()->routeIs($routeName) ? 'text-white bg-white/10' : 'text-white/70 hover:text-white hover:bg-white/5' }}">
                        {{ $label }}
                    </a>
                @endforeach
                <a href="{{ route('booking') }}" class="mt-2 btn-primary text-sm text-center w-full">Book Now</a>
            </div>
        </div>
    </header>

    <main>@yield('content')</main>

    {{-- Footer --}}
    <footer class="relative border-t border-white/5 bg-gaming-darker overflow-hidden">
        <div class="container-gaming py-16 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
                <div>
                    <a href="{{ route('home') }}" class="flex items-center gap-3 mb-5">
                        <div class="w-10 h-10 rounded-xl bg-linear-to-br from-[#006FCE] to-[#00AEEF] flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 11h4m-2-2v4m7-1h.01M16 10h.01M7.5 4h9a4.5 4.5 0 0 1 4.44 5.25l-1.06 6.36a2.7 2.7 0 0 1-4.94 1L13.5 14.5h-3l-1.44 2.11a2.7 2.7 0 0 1-4.94-1L3.06 9.25A4.5 4.5 0 0 1 7.5 4Z"/></svg>
                        </div>
                        <span class="font-display text-xl font-bold tracking-wide text-white">TRUEYE<span class="text-[#00AEEF]">.</span></span>
                    </a>
                    <p class="text-white/50 text-[15px] leading-relaxed mb-6">
                        Premium PS5 Gaming Lounge — Experience next-level gaming with real-time slot availability.
                    </p>
                    <div class="flex gap-3">
                        <a href="{{ $settings['instagram_url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"
                           class="w-10 h-10 rounded-xl glass-panel flex items-center justify-center text-white/50 hover:text-[#00AEEF] transition-all hover:scale-105">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="0.5" fill="currentColor"/></svg>
                        </a>
                        <a href="{{ $settings['facebook_url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"
                           class="w-10 h-10 rounded-xl glass-panel flex items-center justify-center text-white/50 hover:text-[#00AEEF] transition-all hover:scale-105">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14C17.17 2.1 16.35 2 15.47 2 13.63 2 12 3.66 12 6.7v2.8H9v4h3V22h2v-8.5Z"/></svg>
                        </a>
                        <a href="https://wa.me/{{ preg_replace('/\D/', '', $settings['business_whatsapp'] ?? '') }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"
                           class="w-10 h-10 rounded-xl glass-panel flex items-center justify-center text-white/50 hover:text-[#22C55E] transition-all hover:scale-105">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 0 1-13.4 7.8L3 21l1.2-4.6A9 9 0 1 1 21 12Z"/></svg>
                        </a>
                    </div>
                </div>

                <div>
                    <h4 class="font-display text-sm font-semibold text-white/90 tracking-widest uppercase mb-5">Quick Links</h4>
                    <ul class="space-y-3">
                        @foreach (['home' => 'Home', 'games' => 'Games', 'pricing' => 'Pricing', 'about' => 'About', 'contact' => 'Contact'] as $routeName => $label)
                            <li>
                                <a href="{{ route($routeName) }}" class="text-[15px] text-white/50 hover:text-white transition-colors flex items-center gap-3 group">
                                    <span class="w-1 h-1 rounded-full bg-[#00AEEF]/50 group-hover:bg-[#00AEEF] transition-colors"></span>
                                    {{ $label }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h4 class="font-display text-sm font-semibold text-white/90 tracking-widest uppercase mb-5">Contact</h4>
                    <ul class="space-y-4 text-[15px] text-white/50">
                        <li><a href="tel:{{ $settings['business_phone'] ?? '' }}" class="hover:text-[#00AEEF] transition-colors">{{ $settings['business_phone'] ?? '+91 98765 43210' }}</a></li>
                        <li><a href="mailto:{{ $settings['business_email'] ?? '' }}" class="hover:text-[#00AEEF] transition-colors">{{ $settings['business_email'] ?? 'info@trueyegaming.com' }}</a></li>
                        <li>{{ $settings['business_address'] ?? 'Your City, India' }}</li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-display text-sm font-semibold text-white/90 tracking-widest uppercase mb-5">Business Hours</h4>
                    @php($hours = $settings['business_hours'] ?? ['open' => '10:00', 'close' => '22:00', 'days' => 'Monday - Sunday'])
                    <div class="glass-panel p-5">
                        <p class="text-white/70 text-[15px] font-medium">{{ $hours['days'] }}</p>
                        <p class="text-white font-mono text-xl font-bold mt-1.5 tracking-wide">
                            {{ \App\Support\Slots::formatTime($hours['open']) }} – {{ \App\Support\Slots::formatTime($hours['close']) }}
                        </p>
                        <div class="mt-4 flex items-center gap-2 pt-4 border-t border-white/10">
                            <span class="live-dot"></span>
                            <span class="text-xs text-emerald-400 font-medium uppercase tracking-widest">Open Daily</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-16 pt-8 border-t border-white/5 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-white/40 text-[13px]">© {{ date('Y') }} {{ $settings['business_name'] ?? 'TrueYe Gaming' }}. All rights reserved.</p>
                <a href="{{ route('admin.dashboard') }}" class="text-[13px] font-medium text-white/20 hover:text-white/50 transition-colors uppercase tracking-widest">Admin Dashboard</a>
            </div>
        </div>
    </footer>

    {{-- Floating WhatsApp button --}}
    <a href="https://wa.me/{{ preg_replace('/\D/', '', $settings['business_whatsapp'] ?? '919876543210') }}"
       target="_blank" rel="noopener noreferrer" aria-label="Chat with us on WhatsApp"
       class="fixed bottom-6 right-6 z-40 w-14 h-14 rounded-full bg-[#22C55E] flex items-center justify-center shadow-[0_8px_28px_rgba(34,197,94,0.4)] hover:scale-105 transition-transform">
        <svg class="w-6 h-6 text-[#08210f]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 0 1-13.4 7.8L3 21l1.2-4.6A9 9 0 1 1 21 12Z"/></svg>
    </a>

</body>
</html>
