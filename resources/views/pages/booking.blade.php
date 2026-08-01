@extends('layouts.app')

@section('title', 'Live Availability | '.($settings['business_name'] ?? 'TrueYe Gaming'))

@section('content')
<div class="relative pt-32 pb-24 overflow-hidden">
    <div class="bg-ambient" aria-hidden="true"></div>
    <div class="broadcast-grid absolute inset-0 pointer-events-none" aria-hidden="true"></div>

    <div class="container-gaming relative z-10" id="live-slots-board" data-date="{{ $date }}">
        {{-- Header --}}
        @php($isOpenNow = \App\Support\Slots::isOpenNow())
        <div class="text-center mb-8 reveal revealed">
            <span class="section-badge mb-4 inline-flex">
                <span class="live-dot"></span>
                Live Board &middot; Auto-Refreshing
            </span>
            <h1 class="section-heading gradient-text mt-4 mb-5">Book Your Session</h1>
            <p class="text-white/60 max-w-2xl mx-auto text-lg">
                Pick a day, find a green slot, and reserve it on WhatsApp or by phone — confirmation takes minutes.
            </p>
        </div>

        <div id="closed-banner" class="closed-banner rounded-2xl px-6 py-4 mb-10 max-w-2xl mx-auto text-center text-sm font-medium reveal revealed" @if($isOpenNow) style="display:none" @endif>
            <span id="closed-banner-text">We're closed right now &mdash; {{ \App\Support\Slots::nextOpenLabel() }}. You can still browse and plan ahead below.</span>
        </div>

        {{-- Date selector --}}
        <div class="flex flex-wrap items-center justify-center gap-3 mb-10 reveal revealed">
            @foreach ($dateOptions as $option)
                @php($carbon = \Illuminate\Support\Carbon::parse($option))
                <a href="{{ route('booking', ['date' => $option]) }}"
                   class="date-tab {{ $option === $date ? 'active' : '' }}">
                    {{ $loop->first ? 'Today' : ($loop->iteration === 2 ? 'Tomorrow' : $carbon->format('D j M')) }}
                </a>
            @endforeach
        </div>

        {{-- Summary strip --}}
        <div class="grid grid-cols-3 gap-4 max-w-2xl mx-auto mb-12 reveal revealed">
            @php($totalSlots = collect($consoles)->sum(fn ($c) => count($c['slots'])))
            @php($openSlots = collect($consoles)->sum(fn ($c) => collect($c['slots'])->where('status', 'available')->count()))
            <div class="glass-panel p-5 text-center">
                <div class="font-display text-3xl font-bold text-emerald-400 mb-1" id="open-count">{{ $openSlots }}</div>
                <div class="text-[11px] font-medium text-white/40 uppercase tracking-widest">Slots Open</div>
            </div>
            <div class="glass-panel p-5 text-center">
                <div class="font-display text-3xl font-bold gradient-text mb-1">{{ count($consoles) }}</div>
                <div class="text-[11px] font-medium text-white/40 uppercase tracking-widest">Stations</div>
            </div>
            <div class="glass-panel p-5 text-center">
                <div class="font-display text-3xl font-bold text-white mb-1">{{ $totalSlots }}</div>
                <div class="text-[11px] font-medium text-white/40 uppercase tracking-widest">Total Slots</div>
            </div>
        </div>

        {{-- Availability matrix --}}
        @php($statusIcons = [
            'available' => ['d' => 'M5 13l4 4L19 7', 'short' => 'Open'],
            'booked' => ['d' => 'M6 6l12 12M18 6L6 18', 'short' => 'Booked'],
            'reserved' => ['d' => 'M12 7v5l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0Z', 'short' => 'Held'],
            'maintenance' => ['d' => 'M14.5 3.5a3.5 3.5 0 00-4.79 4.79L4 14v3h3l5.71-5.71a3.5 3.5 0 004.79-4.79l-2.5 2.5-2-2 2.5-2.5z', 'short' => 'Maint.'],
            'past' => ['d' => 'M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 1020.354 15.354z', 'short' => 'Closed'],
        ])
        @php($isToday = $date === now()->toDateString())
        @php($nowTime = now()->format('H:i'))
        @php($nowIndex = null)
        @if ($isToday && $isOpenNow && !empty($consoles))
            @foreach ($consoles[0]['slots'] as $i => $w)
                @if ($w['start'] <= $nowTime && $w['end'] > $nowTime)
                    @php($nowIndex = $i)
                @endif
            @endforeach
        @endif

        <div class="glass-panel p-6 sm:p-8 mb-10 reveal revealed">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-6 pb-5 border-b border-white/10">
                <h2 class="font-display font-semibold text-white text-xl uppercase">
                    {{ \Illuminate\Support\Carbon::parse($date)->format('l, j F') }}
                </h2>
                <div class="flex flex-wrap items-center gap-x-5 gap-y-2">
                    @foreach ($statusIcons as $status => $info)
                        <span class="flex items-center gap-1.5 text-[11px] font-medium text-white/50 uppercase tracking-wider">
                            <svg class="w-3.5 h-3.5 slot-{{ $status }}" style="border-radius:4px;padding:2px" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $info['d'] }}"/></svg>
                            {{ ucfirst($status === 'past' ? 'Closed' : $status) }}
                        </span>
                    @endforeach
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="booking-matrix w-full min-w-[640px]">
                    <thead>
                        <tr>
                            <th class="time-label"></th>
                            @foreach ($consoles as $console)
                                @php($openHere = collect($console['slots'])->where('status', 'available')->count())
                                @php($totalHere = count($console['slots']))
                                <th>
                                    {{ $console['name'] }}
                                    <div class="text-[10px] font-sans font-medium normal-case tracking-normal text-white/35 mt-0.5">{{ $console['type'] }}</div>
                                    <span class="station-availability {{ $openHere === 0 ? 'is-full' : '' }}" data-station-chip="{{ $console['id'] }}">{{ $openHere }}/{{ $totalHere }} open</span>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @if (!empty($consoles))
                            @foreach ($consoles[0]['slots'] as $i => $window)
                                <tr class="{{ $i === $nowIndex ? 'now-row' : '' }}">
                                    <td class="time-label">{{ \App\Support\Slots::formatTime($window['start']) }}</td>
                                    @foreach ($consoles as $console)
                                        @php($slot = $console['slots'][$i])
                                        @php($icon = $statusIcons[$slot['status']])
                                        <td>
                                            <div class="slot-cell slot-{{ $slot['status'] }}" data-slot="{{ $console['id'] }}-{{ $slot['start'] }}" title="{{ $slot['label'] }}">
                                                <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon['d'] }}"/></svg>
                                                <span data-slot-text>{{ $icon['short'] }}</span>
                                            </div>
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>

            <p class="text-[11px] font-mono text-white/25 uppercase tracking-widest mt-5 text-right">
                Updated <span id="slots-updated-at">{{ now()->format('g:i:s A') }}</span>
            </p>
        </div>

        {{-- How to book + CTA --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 reveal">
            @foreach ([
                ['1', 'Pick a green slot', 'Anything marked available is yours for the taking — the board updates live.'],
                ['2', 'Message or call us', 'Send us the station, date and time on WhatsApp, or call — we confirm in minutes.'],
                ['3', 'Show up and play', 'No advance payment. Your station is set up and ready when you arrive.'],
            ] as [$step, $stepTitle, $stepDesc])
                <div class="glass-panel p-7 relative overflow-hidden">
                    <div class="font-display text-6xl font-bold text-white/5 absolute top-3 right-5">{{ $step }}</div>
                    <div class="font-display text-lg font-semibold text-white uppercase mb-2">{{ $stepTitle }}</div>
                    <p class="text-white/55 text-[15px] leading-relaxed">{{ $stepDesc }}</p>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-14 reveal">
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="https://wa.me/{{ preg_replace('/\D/', '', $settings['business_whatsapp'] ?? '919876543210') }}?text={{ urlencode('Hi! I want to book a PS5 slot on '.\Illuminate\Support\Carbon::parse($date)->format('j M').'.') }}"
                   target="_blank" rel="noopener noreferrer" class="btn-primary glow-pulse text-base px-9 py-4">
                    Reserve on WhatsApp
                </a>
                <a href="tel:{{ $settings['business_phone'] ?? '' }}" class="btn-outline text-base px-9 py-4">
                    Call {{ $settings['business_phone'] ?? '' }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
