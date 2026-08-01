@extends('layouts.app')

@section('title', 'Games | '.($settings['business_name'] ?? 'TrueYe Gaming'))

@section('content')
<div class="relative pt-32 pb-24 overflow-hidden">
    <div class="bg-ambient" aria-hidden="true"></div>
    <div class="broadcast-grid absolute inset-0 pointer-events-none" aria-hidden="true"></div>

    <div class="container-gaming relative z-10">
        <div class="text-center mb-12 reveal revealed">
            <span class="section-badge mb-4 inline-flex">Game Library</span>
            <h1 class="section-heading gradient-text mt-4 mb-5">Featured Games</h1>
            <p class="text-white/60 max-w-2xl mx-auto text-lg">A curated selection of the best titles available across all our consoles.</p>
        </div>

        {{-- Genre filter --}}
        @php($genres = $games->pluck('genre')->flatMap(fn ($g) => explode('/', $g))->map(fn ($g) => trim($g))->unique()->sort()->values())
        <div class="flex flex-wrap items-center justify-center gap-2.5 mb-12 reveal revealed">
            <button type="button" class="filter-pill active" data-genre-filter="all">All Games</button>
            @foreach ($genres as $genre)
                <button type="button" class="filter-pill" data-genre-filter="{{ $genre }}">{{ $genre }}</button>
            @endforeach
        </div>

        @php($featured = $games->where('is_featured', true))
        @php($others = $games->where('is_featured', false))

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-5 mb-10">
            @foreach (($featured->isNotEmpty() ? $featured : $games) as $game)
                <div class="gaming-card tilt-card group reveal" data-game-genre="{{ $game->genre }}">
                    <div class="tilt-glare"></div>
                    <div class="relative h-48 overflow-hidden bg-linear-to-br from-[#006FCE]/20 to-[#00AEEF]/10 flex items-center justify-center">
                        @if ($game->cover_url)
                            <img src="{{ $game->cover_url }}" alt="{{ $game->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" loading="lazy">
                        @else
                            <span class="font-display text-white/40 text-sm uppercase tracking-widest px-3 text-center">{{ $game->title }}</span>
                        @endif
                        @if ($game->description)
                            <div class="absolute inset-0 bg-black/75 backdrop-blur-[2px] opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center p-4">
                                <p class="text-xs text-white/90 text-center leading-relaxed">{{ \Illuminate\Support\Str::limit($game->description, 90) }}</p>
                            </div>
                        @endif
                    </div>
                    <div class="p-4">
                        <h4 class="font-semibold text-white text-base mb-2 leading-tight">{{ $game->title }}</h4>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[10px] font-semibold uppercase tracking-wider px-2 py-1 rounded-md border text-[#7dd8f8] bg-[#00AEEF]/10 border-[#00AEEF]/20">{{ $game->genre }}</span>
                            <span class="text-[11px] font-medium text-white/40">{{ $game->max_players }}P</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($others->isNotEmpty())
            <div class="flex items-center gap-4 mb-6 mt-4 reveal">
                <h2 class="font-display text-sm font-semibold text-white/50 uppercase tracking-widest whitespace-nowrap">Also In The Library</h2>
                <div class="h-px flex-1 bg-linear-to-r from-white/10 to-transparent"></div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($others as $game)
                    <div class="gaming-card flex items-center gap-4 px-5 py-4 reveal" data-game-genre="{{ $game->genre }}">
                        <div class="w-11 h-11 rounded-xl bg-linear-to-br from-[#006FCE]/25 to-[#00AEEF]/15 border border-white/10 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-[#00AEEF]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 11h4m-2-2v4m7-1h.01M16 10h.01M7.5 4h9a4.5 4.5 0 0 1 4.44 5.25l-1.06 6.36a2.7 2.7 0 0 1-4.94 1L13.5 14.5h-3l-1.44 2.11a2.7 2.7 0 0 1-4.94-1L3.06 9.25A4.5 4.5 0 0 1 7.5 4Z"/></svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="text-sm font-semibold text-white/90 tracking-wide truncate">{{ $game->title }}</div>
                            <div class="text-[11px] font-medium text-[#7dd8f8] uppercase tracking-wider mt-0.5">{{ $game->genre }}</div>
                        </div>
                        <div class="text-[11px] font-medium text-white/40 shrink-0">{{ $game->max_players }}P</div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="text-center mt-16 reveal">
            <p class="text-white/50 mb-5">All games are included in every session — no extra charges.</p>
            <a href="{{ route('booking') }}" class="btn-primary px-8 py-4">Book a Session</a>
        </div>
    </div>
</div>
@endsection
