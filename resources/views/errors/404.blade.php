@extends('layouts.app')

@section('title', 'Page Not Found | '.($settings['business_name'] ?? 'TrueYe Gaming'))

@section('content')
<div class="min-h-screen flex items-center justify-center relative overflow-hidden px-6 pt-20">
    <div class="bg-ambient" aria-hidden="true"></div>
    <div class="broadcast-grid absolute inset-0 pointer-events-none" aria-hidden="true"></div>

    <div class="relative z-10 text-center max-w-lg">
        <p class="font-mono text-[#00AEEF] text-sm tracking-[0.3em] uppercase mb-3">Error 404</p>
        <h1 class="font-display font-bold text-5xl sm:text-6xl text-white uppercase mb-5">
            Slot <span class="gradient-text">Not Found</span>
        </h1>
        <p class="text-white/60 text-lg mb-10 leading-relaxed">
            This page got benched. The station you're looking for doesn't exist — but there are four real ones waiting.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('home') }}" class="btn-primary text-base px-8 py-4">Back to Home</a>
            <a href="{{ route('booking') }}" class="btn-outline text-base px-8 py-4">Check Live Slots</a>
        </div>
    </div>
</div>
@endsection
