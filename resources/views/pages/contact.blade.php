@extends('layouts.app')

@section('title', 'Contact | '.($settings['business_name'] ?? 'TrueYe Gaming'))

@section('content')
<div class="relative pt-32 pb-24 overflow-hidden">
    <div class="bg-ambient" aria-hidden="true"></div>
    <div class="broadcast-grid absolute inset-0 pointer-events-none" aria-hidden="true"></div>
    <div class="container-gaming relative z-10">
        <div class="text-center mb-16 reveal revealed">
            <span class="section-badge mb-4 inline-flex">Contact</span>
            <h2 class="section-heading gradient-text mt-4 mb-5">Get In Touch</h2>
            <p class="text-white/60 max-w-2xl mx-auto text-lg">
                Want to book a slot? Contact us via WhatsApp, call, or fill the enquiry form below.
                We'll confirm your slot availability instantly!
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <div>
                <div class="grid grid-cols-2 gap-4 mb-8">
                    <a href="tel:{{ $settings['business_phone'] ?? '' }}" class="glass-panel p-5 hover:bg-white/[0.04] transition-colors">
                        <div class="text-[11px] text-white/50 font-bold uppercase tracking-widest mb-1.5">Call Us</div>
                        <div class="text-[15px] font-semibold text-[#00AEEF]">{{ $settings['business_phone'] ?? '+91 98765 43210' }}</div>
                    </a>
                    <a href="https://wa.me/{{ preg_replace('/\D/', '', $settings['business_whatsapp'] ?? '') }}" target="_blank" rel="noopener noreferrer" class="glass-panel p-5 hover:bg-white/[0.04] transition-colors">
                        <div class="text-[11px] text-white/50 font-bold uppercase tracking-widest mb-1.5">WhatsApp</div>
                        <div class="text-[15px] font-semibold text-emerald-400">Chat with us</div>
                    </a>
                    <a href="{{ $settings['instagram_url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="glass-panel p-5 hover:bg-white/[0.04] transition-colors">
                        <div class="text-[11px] text-white/50 font-bold uppercase tracking-widest mb-1.5">Instagram</div>
                        <div class="text-[15px] font-semibold text-[#7dd8f8]">@trueyegaming</div>
                    </a>
                    <a href="{{ $settings['facebook_url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="glass-panel p-5 hover:bg-white/[0.04] transition-colors">
                        <div class="text-[11px] text-white/50 font-bold uppercase tracking-widest mb-1.5">Facebook</div>
                        <div class="text-[15px] font-semibold text-blue-400">{{ $settings['business_name'] ?? 'TrueYe Gaming' }}</div>
                    </a>
                </div>

                <div class="space-y-4">
                    <div class="glass-panel p-6">
                        <div class="text-[15px] font-semibold text-white/90 mb-1">Location</div>
                        <div class="text-[15px] text-white/60 leading-relaxed mb-2">{{ $settings['business_address'] ?? 'Your City, India' }}</div>
                        <a href="{{ $settings['google_maps_url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="text-[13px] font-medium text-[#00AEEF] hover:text-white transition-colors">
                            Open in Google Maps →
                        </a>
                    </div>
                    @php($hours = $settings['business_hours'] ?? ['open' => '10:00', 'close' => '22:00', 'days' => 'Monday - Sunday'])
                    <div class="glass-panel p-6">
                        <div class="text-[15px] font-semibold text-white/90 mb-1">Business Hours</div>
                        <div class="text-[15px] text-white/60 mb-1">{{ $hours['days'] }}</div>
                        <div class="text-[15px] font-mono font-medium text-[#00AEEF]">
                            {{ \App\Support\Slots::formatTime($hours['open']) }} – {{ \App\Support\Slots::formatTime($hours['close']) }}
                        </div>
                    </div>
                    <div class="glass-panel p-6">
                        <div class="text-[15px] font-semibold text-white/90 mb-1">Email</div>
                        <a href="mailto:{{ $settings['business_email'] ?? '' }}" class="text-[15px] text-[#00AEEF] hover:text-white transition-colors">
                            {{ $settings['business_email'] ?? 'info@trueyegaming.com' }}
                        </a>
                    </div>
                </div>
            </div>

            <div>
                <div class="glass-panel p-8 relative overflow-hidden">
                    <h3 class="font-display font-bold text-white text-2xl mb-2">Send Enquiry</h3>
                    <p class="text-[15px] text-white/50 mb-8">Not a booking confirmation — we'll contact you to confirm.</p>

                    @if (session('enquiry_sent'))
                        <div class="text-center py-16">
                            <div class="w-20 h-20 rounded-full bg-emerald-500/20 flex items-center justify-center mx-auto mb-6">
                                <svg class="w-10 h-10 text-emerald-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7"/></svg>
                            </div>
                            <h4 class="font-display font-bold text-white text-2xl mb-3">Enquiry Sent!</h4>
                            <p class="text-[15px] text-white/60 mb-8">We'll get back to you shortly to confirm availability.</p>
                            <a href="{{ route('contact') }}" class="btn-outline">Send another enquiry</a>
                        </div>
                    @else
                        <form method="POST" action="{{ route('enquiries.store') }}" class="space-y-5">
                            @csrf
                            <div>
                                <label for="name" class="text-[11px] font-bold text-white/50 uppercase tracking-widest block mb-2">Your Name *</label>
                                <input id="name" name="name" value="{{ old('name') }}" placeholder="e.g. Arjun Sharma" class="gaming-input" required maxlength="120">
                                @error('name')<p class="text-rose-400 text-[13px] mt-1.5">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="phone" class="text-[11px] font-bold text-white/50 uppercase tracking-widest block mb-2">Phone Number *</label>
                                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" placeholder="+91 98765 43210" class="gaming-input" required maxlength="30">
                                @error('phone')<p class="text-rose-400 text-[13px] mt-1.5">{{ $message }}</p>@enderror
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="preferred_date" class="text-[11px] font-bold text-white/50 uppercase tracking-widest block mb-2">Preferred Date</label>
                                    <input id="preferred_date" name="preferred_date" type="date" value="{{ old('preferred_date') }}" min="{{ now()->toDateString() }}" class="gaming-input">
                                </div>
                                <div>
                                    <label for="preferred_time" class="text-[11px] font-bold text-white/50 uppercase tracking-widest block mb-2">Preferred Time</label>
                                    <input id="preferred_time" name="preferred_time" type="time" value="{{ old('preferred_time') }}" class="gaming-input">
                                </div>
                            </div>
                            <div>
                                <label for="message" class="text-[11px] font-bold text-white/50 uppercase tracking-widest block mb-2">Message</label>
                                <textarea id="message" name="message" rows="4" placeholder="How many players? Any specific games? Any questions?" class="gaming-input resize-none" maxlength="2000">{{ old('message') }}</textarea>
                            </div>
                            <button type="submit" class="btn-primary w-full mt-2">Send Enquiry</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
