@extends('layouts.app')

@section('title', 'About | '.($settings['business_name'] ?? 'TrueYe Gaming'))

@section('content')
<div class="relative pt-32 pb-24 overflow-hidden">
    <div class="bg-ambient" aria-hidden="true"></div>
    <div class="broadcast-grid absolute inset-0 pointer-events-none" aria-hidden="true"></div>
    <div class="container-gaming relative z-10">
        <div class="text-center mb-16 reveal revealed">
            <span class="section-badge mb-4 inline-flex">About Us</span>
            <h2 class="section-heading gradient-text mt-4 mb-5">{{ $settings['business_name'] ?? 'TrueYe Gaming' }}</h2>
            <p class="text-white/60 max-w-2xl mx-auto text-lg">{{ $settings['business_tagline'] ?? 'Level Up Your Game' }}</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-24">
            <div class="reveal">
                <h3 class="font-display font-semibold text-white text-3xl mb-6 uppercase">Built by gamers,<br><span class="gradient-text">for gamers</span></h3>
                <div class="space-y-4 text-white/60 text-[16px] leading-relaxed">
                    <p>
                        {{ $settings['business_name'] ?? 'TrueYe Gaming' }} is a premium PS5 gaming lounge built around one idea:
                        everyone deserves access to next-generation gaming without the next-generation price tag.
                    </p>
                    <p>
                        Our lounge features {{ $consoles->count() }} PlayStation 5 stations, each paired with a 4K display and
                        DualSense controllers. Whether you're here for a solo campaign, a fighting-game showdown, or a full
                        squad session — your station is ready.
                    </p>
                    <p>
                        Check live slot availability right on this website, walk in, or reserve ahead on WhatsApp. Easy.
                    </p>
                </div>
            </div>
            <div class="reveal">
                <div class="rounded-2xl overflow-hidden border border-white/10">
                    <img src="{{ asset('images/lounge_hero_bg.webp') }}" alt="Inside the lounge" class="w-full h-full object-cover" loading="lazy">
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach ([[4, '', 'PS5 Stations'], [14, '+', 'Games Library'], [16, '', 'Players at Once'], [7, '', 'Days a Week']] as [$value, $suffix, $label])
                <div class="glass-panel p-8 text-center reveal">
                    <div class="font-display text-4xl font-bold gradient-text mb-2" data-count-to="{{ $value }}" data-count-suffix="{{ $suffix }}">0{{ $suffix }}</div>
                    <div class="text-xs font-medium text-white/40 uppercase tracking-widest">{{ $label }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
