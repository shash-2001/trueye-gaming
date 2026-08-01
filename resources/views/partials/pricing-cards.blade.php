<section class="py-24 relative overflow-hidden">
    <div class="container-gaming relative z-10">
        <div class="text-center mb-16 reveal">
            <span class="section-badge mb-4 inline-flex">Pricing</span>
            <h2 class="section-heading gradient-text mt-4 mb-5">Fair &amp; Transparent Pricing</h2>
            <p class="text-white/60 max-w-2xl mx-auto text-lg">
                Per-person pricing for 1–2 players, flat rates for groups of 3 or 4. More friends = more savings!
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-12">
            @foreach ($pricing as $plan)
                <div class="relative glass-panel tilt-card p-8 flex flex-col reveal {{ $plan->highlight ? 'gradient-border shadow-[0_0_30px_rgba(0,174,239,0.15)] scale-[1.02]' : '' }}">
                    <div class="tilt-glare"></div>
                    @if ($plan->badge)
                        <div class="absolute -top-3 left-1/2 -translate-x-1/2 px-4 py-1.5 rounded-full text-[10px] font-mono font-bold tracking-widest uppercase shadow-lg
                            {{ $plan->highlight ? 'bg-linear-to-r from-[#006FCE] to-[#00AEEF] text-white' : 'bg-panel text-[#7dd8f8] border border-[#00AEEF]/30' }}">
                            {{ $plan->badge }}
                        </div>
                    @endif

                    <h3 class="font-display font-semibold text-white text-xl mb-2 mt-2">{{ $plan->label }}</h3>
                    <p class="text-[15px] text-white/50 mb-6 leading-relaxed">{{ $plan->description }}</p>

                    <div class="mb-8">
                        <div class="flex items-baseline gap-1.5 mb-1">
                            <span class="text-2xl font-bold text-white/40">₹</span>
                            <span class="font-display text-5xl font-bold {{ $plan->highlight ? 'gradient-text' : 'text-white' }}">{{ number_format($plan->price) }}</span>
                        </div>
                        <div class="text-sm font-medium text-white/40 tracking-wide">
                            per {{ $plan->period }} •
                            {{ $plan->players_min === $plan->players_max
                                ? $plan->players_min.' player'.($plan->players_min > 1 ? 's' : '')
                                : $plan->players_min.'–'.$plan->players_max.' players' }}
                        </div>
                    </div>

                    <ul class="space-y-3 mb-8 flex-1">
                        <li class="flex items-center gap-3 text-[15px] text-white/70"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>All games included</li>
                        <li class="flex items-center gap-3 text-[15px] text-white/70"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>{{ $plan->players_max }} controller{{ $plan->players_max > 1 ? 's' : '' }} provided</li>
                        <li class="flex items-center gap-3 text-[15px] text-white/70"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>4K display &amp; headset</li>
                    </ul>

                    <a href="{{ route('contact') }}" class="{{ $plan->highlight ? 'btn-primary' : 'btn-outline' }} w-full">Book This Plan</a>
                </div>
            @endforeach
        </div>

        <div class="glass-panel p-6 max-w-3xl mx-auto text-center reveal">
            <p class="text-[15px] text-white/60 leading-relaxed">
                <span class="text-white/90 font-medium mr-2">How pricing works:</span>
                1–2 players pay <span class="text-[#00AEEF] font-semibold">₹150/person/hour</span>.
                Book as a group of 3 for <span class="text-emerald-400 font-semibold">₹400/hour flat</span>,
                or 4 players for just <span class="text-[#7dd8f8] font-semibold">₹500/hour flat</span>.
            </p>
        </div>
    </div>
</section>
