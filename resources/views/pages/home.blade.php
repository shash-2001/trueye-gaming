@extends('layouts.app')

@section('content')

{{-- Hero --}}
<section class="relative min-h-screen flex items-center justify-center pt-32 pb-24 overflow-hidden border-b border-[rgba(0,174,239,0.1)]">
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/lounge_hero_bg.webp') }}" alt="" class="w-full h-full object-cover object-center opacity-40 mix-blend-screen" fetchpriority="high">
        <div class="absolute inset-0 bg-linear-to-b from-[#0A0A0F]/50 via-[#0A0A0F]/80 to-[#0A0A0F] pointer-events-none"></div>
    </div>
    <div class="broadcast-grid absolute inset-0 pointer-events-none z-0" aria-hidden="true"></div>
    <canvas id="hero-particles" aria-hidden="true"></canvas>

    <div class="container-gaming relative z-10">
        <div class="max-w-4xl mx-auto text-center">
            @php($isOpen = \App\Support\Slots::isOpenNow())
            @php($hours = $settings['business_hours'] ?? ['open' => '10:00', 'close' => '22:00'])
            <div class="mb-8 inline-flex items-center justify-center reveal revealed">
                <span class="section-badge" id="open-status-badge" data-hours-open="{{ $hours['open'] }}" data-hours-close="{{ $hours['close'] }}">
                    <span class="live-dot" id="open-status-dot" @if(!$isOpen) style="display:none" @endif></span>
                    <span class="w-2 h-2 rounded-full bg-white/25" id="closed-status-dot" @if($isOpen) style="display:none" @endif></span>
                    <span id="open-status-text">{{ $isOpen ? 'Live Slots Available' : \App\Support\Slots::nextOpenLabel() }}</span>
                </span>
            </div>

            @php($title = $settings['hero_title'] ?? 'Experience Next-Level Gaming')
            @php($words = explode(' ', $title))
            @php($last = array_pop($words))
            <h1 class="font-display font-semibold text-5xl sm:text-6xl md:text-7xl lg:text-[5.5rem] tracking-tight leading-[1.1] mb-8 reveal revealed">
                <span class="text-white drop-shadow-xl">{{ implode(' ', $words) }} </span>
                <span class="gradient-text-animated drop-shadow-lg">{{ $last }}</span>
            </h1>

            <p class="text-lg md:text-xl text-white/70 max-w-2xl mx-auto mb-12 leading-relaxed font-medium reveal revealed">
                {{ $settings['hero_subtitle'] ?? 'Premium PS5 Gaming Lounge with Real-Time Slot Availability' }}
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-5 reveal revealed">
                <a href="{{ route('booking') }}" class="btn-primary glow-pulse text-base px-8 py-4 w-full sm:w-auto">
                    {{ $settings['hero_cta_text'] ?? 'Book Your Slot Now' }}
                </a>
                <a href="{{ route('pricing') }}" class="btn-outline text-base px-8 py-4 w-full sm:w-auto">View Pricing</a>
            </div>

            <div class="mt-24 pt-12 border-t border-white/10 grid grid-cols-2 md:grid-cols-4 gap-8 relative reveal revealed">
                <div class="absolute inset-0 bg-[#00AEEF]/5 blur-[60px] pointer-events-none rounded-full"></div>
                @foreach ([[4, '', 'PS5 Stations'], [14, '+', 'Premium Games'], [12, 'hr', 'Open Daily'], [4, 'K', 'Display']] as [$value, $suffix, $label])
                    <div class="flex flex-col items-center relative z-10">
                        <div class="font-display text-4xl font-semibold text-white mb-2" data-count-to="{{ $value }}" data-count-suffix="{{ $suffix }}">0{{ $suffix }}</div>
                        <div class="text-sm font-medium text-[#00AEEF] uppercase tracking-widest">{{ $label }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- Game ticker strip --}}
@if ($gameTitles->isNotEmpty())
<div class="ticker-wrap" aria-hidden="true">
    <div class="ticker">
        @for ($i = 0; $i < 2; $i++)
            <div class="ticker-group">
                @foreach ($gameTitles as $gameTitle)
                    <span>{{ $gameTitle }}</span><span class="dot">✦</span>
                @endforeach
            </div>
        @endfor
    </div>
</div>
@endif

{{-- Why choose us --}}
<section class="py-24 relative overflow-hidden">
    <div class="container-gaming relative z-10">
        <div class="text-center mb-16 reveal">
            <span class="section-badge mb-4 inline-flex">Why Choose Us</span>
            <h2 class="section-heading gradient-text mt-4 mb-5">The Ultimate Gaming Experience</h2>
            <p class="text-white/60 max-w-2xl mx-auto text-lg">
                We've built the perfect gaming lounge from the ground up — every detail designed for maximum enjoyment and comfort.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ([
                ['Premium PS5 Consoles', '4 latest PlayStation 5 consoles with DualSense controllers for immersive haptic feedback gaming.',
                 'M6 11h4m-2-2v4m7-1h.01M16 10h.01M7.5 4h9a4.5 4.5 0 0 1 4.44 5.25l-1.06 6.36a2.7 2.7 0 0 1-4.94 1L13.5 14.5h-3l-1.44 2.11a2.7 2.7 0 0 1-4.94-1L3.06 9.25A4.5 4.5 0 0 1 7.5 4Z'],
                ['4K Ultra HD Displays', 'Crystal-clear 4K OLED & QLED displays paired with Dolby Atmos surround sound systems.',
                 'M3 5.5h18v11H3v-11Zm6 14h6m-3-3v3'],
                ['Live Slot Availability', "Check real-time slot availability on our website — no calls needed to know if we're free.",
                 'M2 9a15 15 0 0 1 20 0M5.5 12.5a10 10 0 0 1 13 0M9 16a5 5 0 0 1 6 0m-3 3h.01'],
                ['Flexible Timing', 'Open daily from 10 AM to 10 PM. Walk-in or contact us to reserve your preferred time slot.',
                 'M12 7v5l3 3m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
                ['Clean & Safe Environment', 'Sanitized controllers, comfortable seating, and a well-maintained gaming environment.',
                 'M12 3l7 3v5c0 4.5-3 8.5-7 10-4-1.5-7-5.5-7-10V6l7-3Zm-2.5 9 2 2 3.5-4'],
                ['Affordable Pricing', 'Group-friendly pricing — the more players, the better the deal. Starting at just ₹150/person/hr.',
                 'M6 4h12M6 8h12m-9.5 0c0 5 4 5 6.5 12M6 12h5'],
            ] as [$featTitle, $featDesc, $iconPath])
                <div class="glass-panel p-8 reveal group">
                    <div class="w-14 h-14 rounded-2xl bg-linear-to-br from-[#006FCE]/25 to-[#00AEEF]/15 border border-white/10 flex items-center justify-center mb-6 transition-all duration-300 group-hover:scale-110 group-hover:border-[#00AEEF]/40 group-hover:shadow-[0_0_20px_rgba(0,174,239,0.2)]">
                        <svg class="w-7 h-7 text-[#00AEEF]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconPath }}"/></svg>
                    </div>
                    <h3 class="font-display font-semibold text-white text-xl mb-3">{{ $featTitle }}</h3>
                    <p class="text-white/60 leading-relaxed text-[15px]">{{ $featDesc }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<div class="glow-divider"></div>

{{-- Gaming stations --}}
<section class="py-24 relative overflow-hidden bg-gaming-darker/60">
    <div class="container-gaming relative z-10">
        <div class="text-center mb-16 reveal">
            <span class="section-badge mb-4 inline-flex">Our Setup</span>
            <h2 class="section-heading gradient-text mt-4 mb-5">Gaming Stations</h2>
            <p class="text-white/60 max-w-2xl mx-auto text-lg">
                State-of-the-art PS5 consoles paired with 4K displays for the ultimate gaming experience.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($consoles as $console)
                <div class="glass-panel tilt-card p-6 reveal relative">
                    <div class="tilt-glare"></div>
                    <div class="flex items-center justify-between mb-5">
                        <span class="font-display text-[11px] font-bold text-white/30 tracking-[0.2em] uppercase">Station {{ $loop->iteration }}</span>
                        <span class="status-badge {{ $console->status === 'active' ? 'status-available' : 'status-maintenance' }}">
                            {{ $console->status === 'active' ? 'Active' : 'Maintenance' }}
                        </span>
                    </div>

                    <div class="relative h-44 rounded-2xl overflow-hidden mb-5 bg-white/5 border border-white/5">
                        @if ($console->image_url)
                            <img src="{{ $console->image_url }}" alt="{{ $console->name }}" class="w-full h-full object-cover" loading="lazy">
                        @endif
                        <div class="absolute inset-0 bg-linear-to-t from-black/60 to-transparent opacity-60"></div>
                    </div>

                    <h3 class="font-display font-semibold text-white text-xl mb-1">{{ $console->name }}</h3>
                    <p class="text-sm font-medium text-[#00AEEF] mb-4">{{ $console->typeLabel() }}</p>

                    <div class="space-y-2 text-sm text-white/50">
                        <p>{{ $console->tv_details ?? '4K Display' }}</p>
                        <p>{{ $console->controller_count }} Controllers</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Pricing --}}
@if ($pricing->isNotEmpty())
    @include('partials.pricing-cards', ['pricing' => $pricing])
@endif

{{-- Reviews --}}
@if ($reviews->isNotEmpty())
<section class="py-24 relative overflow-hidden">
    <div class="container-gaming relative z-10">
        <div class="text-center mb-16 reveal">
            <span class="section-badge mb-4 inline-flex">Reviews</span>
            <h2 class="section-heading gradient-text mt-4 mb-5">What Players Say</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ($reviews as $review)
                <div class="glass-panel p-8 reveal">
                    <div class="flex gap-1.5 mb-6">
                        @for ($i = 1; $i <= 5; $i++)
                            <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-amber-400' : 'text-white/10' }}" fill="currentColor" viewBox="0 0 24 24"><path d="m12 2 2.9 6.9 7.1.6-5.4 4.8 1.6 7L12 17.5 5.8 21.3l1.6-7L2 9.5l7.1-.6L12 2Z"/></svg>
                        @endfor
                    </div>
                    <p class="text-[15px] text-white/70 leading-relaxed mb-8 italic">&ldquo;{{ $review->review_text }}&rdquo;</p>
                    <div class="flex items-center gap-4 pt-6 border-t border-white/5">
                        <div class="w-10 h-10 rounded-full bg-linear-to-br from-[#006FCE] to-[#00AEEF] flex items-center justify-center font-display font-bold text-white text-sm">
                            {{ mb_substr($review->reviewer_name, 0, 1) }}
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-white">{{ $review->reviewer_name }}</div>
                            <div class="text-xs text-white/40 uppercase tracking-wider mt-0.5">Verified Player</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<div class="glow-divider"></div>

{{-- Final CTA --}}
<section class="py-24 bg-gaming-darker border-t border-white/5">
    <div class="container-gaming">
        <div class="gaming-card p-10 sm:p-16 text-center max-w-4xl mx-auto border-t-4 border-t-[#006FCE] reveal">
            <h2 class="section-heading text-white mb-6">Ready to take the arena?</h2>
            <p class="text-white/60 text-lg max-w-2xl mx-auto mb-10 leading-relaxed">
                Four stations, real-time availability, zero guesswork. Reserve your slot online or message us directly to book your next session.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('booking') }}" class="btn-primary text-base px-8 py-4">Check Live Slots</a>
                <a href="https://wa.me/{{ preg_replace('/\D/', '', $settings['business_whatsapp'] ?? '919876543210') }}"
                   target="_blank" rel="noopener noreferrer" class="btn-outline text-base px-8 py-4">Message on WhatsApp</a>
            </div>
        </div>
    </div>
</section>

@endsection
