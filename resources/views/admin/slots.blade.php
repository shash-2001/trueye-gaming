@extends('layouts.admin')

@section('title', 'Slot Manager')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="font-display font-bold text-white text-2xl uppercase mb-1">Slot Manager</h1>
        <p class="text-sm text-white/40">Click any slot to book, edit, or change its status</p>
    </div>
    <form method="GET" action="{{ route('admin.slots') }}" class="flex items-center gap-2">
        <input type="date" name="date" value="{{ $date }}" class="gaming-input text-sm w-44 py-2" onchange="this.form.submit()">
        <a href="{{ route('admin.slots') }}" class="px-3 py-2 text-xs rounded-lg glass border border-white/10 text-[#00AEEF] hover:border-[#00AEEF]/30 transition-all">Today</a>
    </form>
</div>

<p class="text-sm text-white/50 mb-6">{{ \Illuminate\Support\Carbon::parse($date)->format('l, j F Y') }}</p>

<div class="grid grid-cols-1 xl:grid-cols-2 gap-5">
    @foreach ($consoles as $console)
        <div class="gaming-card p-5">
            <h3 class="font-display font-bold text-white text-base mb-4 uppercase">{{ $console['name'] }}</h3>
            <div class="space-y-1.5">
                @foreach ($console['slots'] as $slot)
                    @php($existing = $bookings->get($console['id'].'-'.$slot['start']))
                    <button type="button"
                        class="w-full slot-row slot-{{ $slot['status'] }} cursor-pointer hover:brightness-110 transition-all text-left"
                        onclick="openSlotEditor(this)"
                        data-console-id="{{ $console['id'] }}"
                        data-console-name="{{ $console['name'] }}"
                        data-start="{{ $slot['start'] }}"
                        data-end="{{ $slot['end'] }}"
                        data-status="{{ $slot['status'] }}"
                        data-booking-id="{{ $existing?->id }}"
                        data-note="{{ $existing?->note }}"
                        data-players="{{ $existing?->player_count }}">
                        <span class="text-sm font-mono font-semibold tabular-nums">
                            {{ \App\Support\Slots::formatTime($slot['start']) }} – {{ \App\Support\Slots::formatTime($slot['end']) }}
                        </span>
                        <span class="text-xs font-bold uppercase tracking-wider flex items-center gap-2">
                            @if ($existing?->note)<span class="text-white/40 normal-case font-normal max-w-28 truncate">{{ $existing->note }}</span>@endif
                            {{ $slot['label'] }}
                        </span>
                    </button>
                @endforeach
            </div>
        </div>
    @endforeach
</div>

{{-- Slot editor modal --}}
<div id="slot-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" onclick="closeSlotEditor()"></div>
    <div class="relative gaming-card p-6 w-full max-w-md z-10 bg-gaming-darker">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 id="slot-modal-title" class="font-display font-bold text-white text-lg uppercase">Edit Slot</h3>
                <p id="slot-modal-console" class="text-sm text-white/40 mt-0.5"></p>
            </div>
            <button type="button" onclick="closeSlotEditor()" class="p-1 text-white/40 hover:text-white">✕</button>
        </div>

        <form id="slot-form" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="_method" id="slot-method" value="POST">
            <input type="hidden" name="console_id" id="slot-console-id">
            <input type="hidden" name="date" value="{{ $date }}">

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="text-xs text-white/50 uppercase tracking-wider block mb-1.5">Start</label>
                    <input type="time" name="start_time" id="slot-start" class="gaming-input py-2.5" required>
                </div>
                <div>
                    <label class="text-xs text-white/50 uppercase tracking-wider block mb-1.5">End</label>
                    <input type="time" name="end_time" id="slot-end" class="gaming-input py-2.5" required>
                </div>
            </div>

            <div>
                <label class="text-xs text-white/50 uppercase tracking-wider block mb-1.5">Status</label>
                <select name="status" id="slot-status" class="gaming-input py-2.5">
                    <option value="booked">Booked</option>
                    <option value="available">Available</option>
                    <option value="reserved">Reserved</option>
                    <option value="maintenance">Maintenance</option>
                </select>
            </div>

            <div>
                <label class="text-xs text-white/50 uppercase tracking-wider block mb-1.5">Players (1–4)</label>
                <input type="number" name="player_count" id="slot-players" min="1" max="4" class="gaming-input py-2.5" placeholder="Optional">
            </div>

            <div>
                <label class="text-xs text-white/50 uppercase tracking-wider block mb-1.5">Internal Note (not shown publicly)</label>
                <input name="note" id="slot-note" class="gaming-input py-2.5" placeholder="e.g. Regular customer" maxlength="200">
            </div>

            <div class="flex gap-3 pt-1">
                <button type="button" id="slot-delete-btn" class="hidden px-4 py-2.5 rounded-lg text-sm font-medium bg-red-500/10 border border-red-500/20 text-red-400 hover:bg-red-500/20 transition-all" onclick="deleteSlot()">Delete</button>
                <button type="submit" class="btn-primary flex-1" id="slot-submit-btn">Save Slot</button>
            </div>
        </form>

        <form id="slot-delete-form" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    </div>
</div>

<script>
    const storeUrl = @json(route('admin.slots.store'));
    const slotBase = @json(url('admin/slots'));

    function openSlotEditor(el) {
        const d = el.dataset;
        document.getElementById('slot-modal').classList.remove('hidden');
        document.getElementById('slot-modal-title').textContent = d.bookingId ? 'Edit Slot' : 'Add Booking';
        document.getElementById('slot-modal-console').textContent = d.consoleName;
        document.getElementById('slot-console-id').value = d.consoleId;
        document.getElementById('slot-start').value = d.start;
        document.getElementById('slot-end').value = d.end;
        document.getElementById('slot-status').value = d.bookingId ? d.status : 'booked';
        document.getElementById('slot-players').value = d.players || '';
        document.getElementById('slot-note').value = d.note || '';

        const form = document.getElementById('slot-form');
        const methodInput = document.getElementById('slot-method');
        const deleteBtn = document.getElementById('slot-delete-btn');
        if (d.bookingId) {
            form.action = `${slotBase}/${d.bookingId}`;
            methodInput.value = 'PUT';
            deleteBtn.classList.remove('hidden');
            document.getElementById('slot-delete-form').action = `${slotBase}/${d.bookingId}`;
        } else {
            form.action = storeUrl;
            methodInput.value = 'POST';
            deleteBtn.classList.add('hidden');
        }
    }

    function closeSlotEditor() {
        document.getElementById('slot-modal').classList.add('hidden');
    }

    function deleteSlot() {
        if (confirm('Delete this booking?')) document.getElementById('slot-delete-form').submit();
    }
</script>
@endsection
