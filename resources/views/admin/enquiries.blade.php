@extends('layouts.admin')

@section('title', 'Enquiries')

@section('content')
<h1 class="font-display font-bold text-white text-2xl uppercase mb-6">Enquiries</h1>

<div class="flex gap-2 mb-6 flex-wrap">
    @foreach (['all', 'new', 'read', 'replied', 'rejected'] as $status)
        <a href="{{ route('admin.enquiries', $status === 'all' ? [] : ['status' => $status]) }}"
           class="px-4 py-2 rounded-full text-xs font-semibold uppercase tracking-wider transition-all
               {{ $filter === $status ? 'bg-[#00AEEF]/15 text-[#00AEEF] border border-[#00AEEF]/30' : 'bg-white/[0.03] text-white/50 border border-white/10 hover:text-white' }}">
            {{ ucfirst($status) }}
        </a>
    @endforeach
</div>

<div class="space-y-3 mb-6">
    @forelse ($enquiries as $enquiry)
        <div class="gaming-card p-5">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                <div class="min-w-0">
                    <div class="flex items-center gap-3 mb-1 flex-wrap">
                        <span class="font-semibold text-white">{{ $enquiry->name }}</span>
                        <a href="tel:{{ $enquiry->phone }}" class="text-sm text-[#00AEEF]">{{ $enquiry->phone }}</a>
                        <span class="status-badge {{ ['new' => 'status-reserved', 'read' => 'status-maintenance', 'replied' => 'status-available', 'rejected' => 'status-booked'][$enquiry->status] }}">{{ ucfirst($enquiry->status) }}</span>
                    </div>
                    @if ($enquiry->preferred_date || $enquiry->preferred_time)
                        <p class="text-xs text-white/40 mb-1 font-mono">
                            Wants: {{ $enquiry->preferred_date?->format('d M Y') ?? 'any date' }} {{ $enquiry->preferred_time ? '@ '.$enquiry->preferred_time : '' }}
                        </p>
                    @endif
                    @if ($enquiry->message)
                        <p class="text-sm text-white/60 leading-relaxed">{{ $enquiry->message }}</p>
                    @endif
                    <p class="text-[11px] text-white/25 mt-2">{{ $enquiry->created_at->diffForHumans() }}</p>
                </div>
                <form method="POST" action="{{ route('admin.enquiries.update', $enquiry) }}" class="shrink-0">
                    @csrf
                    @method('PUT')
                    <select name="status" class="gaming-input py-2 text-sm w-36" onchange="this.form.submit()">
                        @foreach (['new', 'read', 'replied', 'rejected'] as $status)
                            <option value="{{ $status }}" @selected($enquiry->status === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>
    @empty
        <p class="text-sm text-white/40 py-10 text-center">No enquiries {{ $filter !== 'all' ? 'with status "'.$filter.'"' : 'yet' }}.</p>
    @endforelse
</div>

{{ $enquiries->links() }}
@endsection
