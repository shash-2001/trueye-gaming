@extends('layouts.admin')

@section('title', 'Pricing')

@section('content')
<h1 class="font-display font-bold text-white text-2xl uppercase mb-2">Pricing Plans</h1>
<p class="text-sm text-white/40 mb-6">Changes reflect on the public site immediately.</p>

<div class="grid grid-cols-1 xl:grid-cols-2 gap-5">
    @foreach ($plans as $plan)
        <form method="POST" action="{{ route('admin.pricing.update', $plan) }}" class="gaming-card p-5 space-y-3">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="text-xs text-white/50 uppercase tracking-wider block mb-1">Label</label>
                    <input name="label" value="{{ $plan->label }}" class="gaming-input py-2" required>
                </div>
                <div>
                    <label class="text-xs text-white/50 uppercase tracking-wider block mb-1">Price (₹ per {{ $plan->period }})</label>
                    <input name="price" type="number" step="0.01" min="0" value="{{ $plan->price }}" class="gaming-input py-2" required>
                </div>
            </div>
            <div>
                <label class="text-xs text-white/50 uppercase tracking-wider block mb-1">Description</label>
                <input name="description" value="{{ $plan->description }}" class="gaming-input py-2">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="text-xs text-white/50 uppercase tracking-wider block mb-1">Badge</label>
                    <input name="badge" value="{{ $plan->badge }}" class="gaming-input py-2" placeholder="Best Value">
                </div>
                <div class="flex items-end gap-5 pb-1">
                    <label class="flex items-center gap-2 text-sm text-white/60">
                        <input type="checkbox" name="highlight" value="1" @checked($plan->highlight) class="accent-[#00AEEF] w-4 h-4"> Highlight
                    </label>
                    <label class="flex items-center gap-2 text-sm text-white/60">
                        <input type="checkbox" name="is_active" value="1" @checked($plan->is_active) class="accent-[#00AEEF] w-4 h-4"> Active
                    </label>
                </div>
            </div>
            <p class="text-xs text-white/30">{{ $plan->players_min === $plan->players_max ? $plan->players_min.' player'.($plan->players_min > 1 ? 's' : '') : $plan->players_min.'–'.$plan->players_max.' players' }}</p>
            <button type="submit" class="btn-primary text-sm px-6 py-2.5">Save</button>
        </form>
    @endforeach
</div>
@endsection
