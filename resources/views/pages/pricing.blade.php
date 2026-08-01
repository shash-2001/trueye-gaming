@extends('layouts.app')

@section('title', 'Pricing | '.($settings['business_name'] ?? 'TrueYe Gaming'))

@section('content')
<div class="relative pt-20 pb-8 overflow-hidden">
    <div class="bg-ambient" aria-hidden="true"></div>
    <div class="relative z-10">
    @include('partials.pricing-cards', ['pricing' => $pricing])

    @if ($faqs->isNotEmpty())
    <section class="pb-24">
        <div class="container-gaming max-w-3xl">
            <div class="text-center mb-14 reveal">
                <span class="section-badge mb-4 inline-flex">FAQs</span>
                <h2 class="section-heading gradient-text mt-4">Common Questions</h2>
            </div>

            <div class="space-y-4" data-faq-list>
                @foreach ($faqs as $faq)
                    <div class="glass-panel overflow-hidden reveal">
                        <button type="button" data-faq-toggle class="w-full px-8 py-6 flex items-center justify-between text-left gap-6">
                            <span class="text-[15px] font-semibold text-white/90">{{ $faq->question }}</span>
                            <svg class="w-5 h-5 shrink-0 text-white/30 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                        </button>
                        <div data-faq-body class="hidden">
                            <div class="px-8 pb-6 text-[15px] text-white/60 leading-relaxed border-t border-white/5 pt-5">{{ $faq->answer }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
    </div>
</div>
@endsection
