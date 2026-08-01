@extends('layouts.admin')

@section('title', 'Settings')

@section('content')
<h1 class="font-display font-bold text-white text-2xl uppercase mb-2">Site Settings</h1>
<p class="text-sm text-white/40 mb-6">Business info shown across the public website.</p>

@php($hours = $values['business_hours'] ?? ['open' => '10:00', 'close' => '22:00', 'days' => 'Monday - Sunday'])

<form method="POST" action="{{ route('admin.settings.update') }}" class="max-w-3xl space-y-6">
    @csrf
    @method('PUT')

    <div class="gaming-card p-6 space-y-4">
        <h2 class="font-display font-semibold text-white text-lg uppercase">Business</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="text-xs text-white/50 uppercase tracking-wider block mb-1.5">Business Name</label>
                <input name="business_name" value="{{ $values['business_name'] ?? '' }}" class="gaming-input py-2.5" required>
            </div>
            <div>
                <label class="text-xs text-white/50 uppercase tracking-wider block mb-1.5">Tagline</label>
                <input name="business_tagline" value="{{ $values['business_tagline'] ?? '' }}" class="gaming-input py-2.5">
            </div>
            <div>
                <label class="text-xs text-white/50 uppercase tracking-wider block mb-1.5">Phone</label>
                <input name="business_phone" value="{{ $values['business_phone'] ?? '' }}" class="gaming-input py-2.5" required>
            </div>
            <div>
                <label class="text-xs text-white/50 uppercase tracking-wider block mb-1.5">WhatsApp</label>
                <input name="business_whatsapp" value="{{ $values['business_whatsapp'] ?? '' }}" class="gaming-input py-2.5" required>
            </div>
            <div>
                <label class="text-xs text-white/50 uppercase tracking-wider block mb-1.5">Email</label>
                <input name="business_email" type="email" value="{{ $values['business_email'] ?? '' }}" class="gaming-input py-2.5" required>
            </div>
            <div>
                <label class="text-xs text-white/50 uppercase tracking-wider block mb-1.5">Google Maps URL</label>
                <input name="google_maps_url" value="{{ $values['google_maps_url'] ?? '' }}" class="gaming-input py-2.5">
            </div>
        </div>
        <div>
            <label class="text-xs text-white/50 uppercase tracking-wider block mb-1.5">Address</label>
            <input name="business_address" value="{{ $values['business_address'] ?? '' }}" class="gaming-input py-2.5" required>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="text-xs text-white/50 uppercase tracking-wider block mb-1.5">Instagram URL</label>
                <input name="instagram_url" value="{{ $values['instagram_url'] ?? '' }}" class="gaming-input py-2.5">
            </div>
            <div>
                <label class="text-xs text-white/50 uppercase tracking-wider block mb-1.5">Facebook URL</label>
                <input name="facebook_url" value="{{ $values['facebook_url'] ?? '' }}" class="gaming-input py-2.5">
            </div>
        </div>
    </div>

    <div class="gaming-card p-6 space-y-4">
        <h2 class="font-display font-semibold text-white text-lg uppercase">Hours</h2>
        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="text-xs text-white/50 uppercase tracking-wider block mb-1.5">Open</label>
                <input name="hours_open" type="time" value="{{ $hours['open'] }}" class="gaming-input py-2.5" required>
            </div>
            <div>
                <label class="text-xs text-white/50 uppercase tracking-wider block mb-1.5">Close</label>
                <input name="hours_close" type="time" value="{{ $hours['close'] }}" class="gaming-input py-2.5" required>
            </div>
            <div>
                <label class="text-xs text-white/50 uppercase tracking-wider block mb-1.5">Days</label>
                <input name="hours_days" value="{{ $hours['days'] }}" class="gaming-input py-2.5" required>
            </div>
        </div>
        <p class="text-xs text-white/30">Hours also control which slot windows appear on the booking board.</p>
    </div>

    <div class="gaming-card p-6 space-y-4">
        <h2 class="font-display font-semibold text-white text-lg uppercase">Homepage Hero</h2>
        <div>
            <label class="text-xs text-white/50 uppercase tracking-wider block mb-1.5">Title</label>
            <input name="hero_title" value="{{ $values['hero_title'] ?? '' }}" class="gaming-input py-2.5" required>
        </div>
        <div>
            <label class="text-xs text-white/50 uppercase tracking-wider block mb-1.5">Subtitle</label>
            <input name="hero_subtitle" value="{{ $values['hero_subtitle'] ?? '' }}" class="gaming-input py-2.5" required>
        </div>
        <div>
            <label class="text-xs text-white/50 uppercase tracking-wider block mb-1.5">CTA Button Text</label>
            <input name="hero_cta_text" value="{{ $values['hero_cta_text'] ?? '' }}" class="gaming-input py-2.5" required>
        </div>
    </div>

    <button type="submit" class="btn-primary px-8 py-3">Save Settings</button>
</form>
@endsection
