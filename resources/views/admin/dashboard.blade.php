@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<h1 class="font-display font-bold text-white text-2xl mb-6 uppercase">Dashboard</h1>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @foreach ([
        [$consoleCount, 'Active Consoles', 'text-[#00AEEF]'],
        [$todayBookings, "Today's Bookings", 'text-emerald-400'],
        [$gameCount, 'Games in Library', 'text-purple-400'],
        [$newEnquiries, 'New Enquiries', 'text-rose-400'],
    ] as [$value, $label, $color])
        <div class="gaming-card p-5">
            <div class="font-display text-3xl font-bold {{ $color }} mb-1">{{ $value }}</div>
            <div class="text-xs text-white/40 uppercase tracking-wider">{{ $label }}</div>
        </div>
    @endforeach
</div>

<div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
    <div class="gaming-card p-6">
        <div class="flex items-center justify-between mb-5">
            <h2 class="font-display font-semibold text-white text-lg uppercase">Today's Schedule</h2>
            <a href="{{ route('admin.slots') }}" class="text-xs text-[#00AEEF] hover:text-white transition-colors uppercase tracking-wider">Open Slot Manager →</a>
        </div>
        @forelse ($todaySchedule as $booking)
            <div class="flex items-center justify-between px-4 py-3 rounded-lg bg-white/[0.02] border border-white/5 mb-2">
                <div>
                    <span class="text-sm font-medium text-white/80">{{ $booking->console->name ?? '—' }}</span>
                    <span class="text-xs text-white/40 ml-3 font-mono">
                        {{ \App\Support\Slots::formatTime(substr($booking->start_time, 0, 5)) }} – {{ \App\Support\Slots::formatTime(substr($booking->end_time, 0, 5)) }}
                    </span>
                </div>
                <span class="status-badge status-{{ $booking->status }}">{{ ucfirst($booking->status) }}</span>
            </div>
        @empty
            <p class="text-sm text-white/40 py-6 text-center">No bookings yet today.</p>
        @endforelse
    </div>

    <div class="gaming-card p-6">
        <div class="flex items-center justify-between mb-5">
            <h2 class="font-display font-semibold text-white text-lg uppercase">Recent Enquiries</h2>
            <a href="{{ route('admin.enquiries') }}" class="text-xs text-[#00AEEF] hover:text-white transition-colors uppercase tracking-wider">View All →</a>
        </div>
        @forelse ($recentEnquiries as $enquiry)
            <div class="flex items-center justify-between px-4 py-3 rounded-lg bg-white/[0.02] border border-white/5 mb-2">
                <div>
                    <span class="text-sm font-medium text-white/80">{{ $enquiry->name }}</span>
                    <span class="text-xs text-white/40 ml-3">{{ $enquiry->phone }}</span>
                </div>
                <span class="status-badge {{ $enquiry->status === 'new' ? 'status-reserved' : 'status-maintenance' }}">{{ ucfirst($enquiry->status) }}</span>
            </div>
        @empty
            <p class="text-sm text-white/40 py-6 text-center">No enquiries yet.</p>
        @endforelse
    </div>
</div>
@endsection
