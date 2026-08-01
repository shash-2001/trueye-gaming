@extends('layouts.admin')

@section('title', 'Consoles')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="font-display font-bold text-white text-2xl uppercase">Consoles</h1>
    <button type="button" data-modal-open="add-console-modal" class="btn-primary text-sm px-6 py-2.5">+ Add Console</button>
</div>

<div class="grid grid-cols-1 xl:grid-cols-2 gap-5 mb-8">
    @foreach ($consoles as $console)
        <form method="POST" action="{{ route('admin.consoles.update', $console) }}" enctype="multipart/form-data" class="gaming-card p-5">
            @csrf
            @method('PUT')
            <div class="flex gap-4 mb-4">
                <div class="w-20 h-20 rounded-lg overflow-hidden bg-white/5 border border-white/10 shrink-0 flex items-center justify-center">
                    @if ($console->image_url)
                        <img src="{{ $console->image_url }}" alt="" class="w-full h-full object-cover">
                    @else
                        <span class="text-[9px] text-white/30 uppercase tracking-wider text-center px-1">No image</span>
                    @endif
                </div>
                <div class="flex-1">
                    <label class="text-xs text-white/50 uppercase tracking-wider block mb-1">Name</label>
                    <input name="name" value="{{ $console->name }}" class="gaming-input py-2" required>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 mb-3">
                <div>
                    <label class="text-xs text-white/50 uppercase tracking-wider block mb-1">Type</label>
                    <select name="type" class="gaming-input py-2">
                        @foreach (\App\Models\GameConsole::TYPE_LABELS as $value => $label)
                            <option value="{{ $value }}" @selected($console->type === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-xs text-white/50 uppercase tracking-wider block mb-1">Status</label>
                    <select name="status" class="gaming-input py-2">
                        @foreach (['active', 'maintenance', 'inactive'] as $status)
                            <option value="{{ $status }}" @selected($console->status === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-xs text-white/50 uppercase tracking-wider block mb-1">Controllers</label>
                    <input name="controller_count" type="number" min="1" max="8" value="{{ $console->controller_count }}" class="gaming-input py-2" required>
                </div>
                <div>
                    <label class="text-xs text-white/50 uppercase tracking-wider block mb-1">TV Details</label>
                    <input name="tv_details" value="{{ $console->tv_details }}" class="gaming-input py-2">
                </div>
            </div>

            <div class="mb-3">
                <label class="text-[10px] text-white/40 uppercase tracking-wider block mb-1">Upload cover image</label>
                <input type="file" name="image_file" accept="image/*"
                       class="block w-full text-xs text-white/50 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-[#00AEEF]/15 file:text-[#00AEEF] file:text-xs file:font-semibold hover:file:bg-[#00AEEF]/25 file:cursor-pointer">
            </div>
            <input type="hidden" name="image_url" value="{{ $console->image_url }}">
            <input type="hidden" name="games_installed" value="{{ implode(', ', $console->games_installed ?? []) }}">
            <input type="hidden" name="sort_order" value="{{ $console->sort_order }}">

            <div class="flex justify-between items-center pt-1 border-t border-white/5 mt-1">
                <button type="submit" class="btn-primary text-sm px-6 py-2.5">Save</button>
                <button type="submit" form="delete-console-{{ $console->id }}" class="text-xs text-red-400/60 hover:text-red-400 uppercase tracking-wider"
                        onclick="return confirm('Delete {{ $console->name }}? Its bookings will be removed too.')">Delete</button>
            </div>
        </form>
        <form id="delete-console-{{ $console->id }}" method="POST" action="{{ route('admin.consoles.destroy', $console) }}" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    @endforeach
</div>

<div id="add-console-modal" class="modal-overlay hidden">
    <div class="modal-backdrop" data-modal-close></div>
    <div class="modal-card p-6">
        <div class="flex items-center justify-between mb-5">
            <h2 class="font-display font-semibold text-white text-lg uppercase">Add Console</h2>
            <button type="button" data-modal-close class="p-1 text-white/40 hover:text-white text-lg leading-none">✕</button>
        </div>
        <form method="POST" action="{{ route('admin.consoles.store') }}" enctype="multipart/form-data" class="space-y-3">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <input name="name" placeholder="PS5 #5" class="gaming-input py-2" required>
                <select name="type" class="gaming-input py-2">
                    @foreach (\App\Models\GameConsole::TYPE_LABELS as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
                <select name="status" class="gaming-input py-2">
                    <option value="active">Active</option>
                    <option value="maintenance">Maintenance</option>
                    <option value="inactive">Inactive</option>
                </select>
                <input name="controller_count" type="number" min="1" max="8" value="2" class="gaming-input py-2" required>
            </div>
            <input name="tv_details" placeholder='55" 4K OLED' class="gaming-input py-2">
            <div>
                <label class="text-[10px] text-white/40 uppercase tracking-wider block mb-1">Cover image (upload)</label>
                <input type="file" name="image_file" accept="image/*"
                       class="block w-full text-sm text-white/50 file:mr-4 file:py-2.5 file:px-5 file:rounded-xl file:border-0 file:bg-linear-to-r file:from-[#006FCE] file:to-[#00AEEF] file:text-white file:text-sm file:font-semibold file:cursor-pointer hover:file:brightness-110">
                <p class="text-[11px] text-white/30 mt-1.5">JPG, PNG, WEBP or AVIF — up to 4 MB. Or paste a URL below instead.</p>
            </div>
            <input name="image_url" placeholder="…or image URL (optional)" class="gaming-input py-2">
            <input type="hidden" name="games_installed" value="">
            <input type="hidden" name="sort_order" value="{{ $consoles->max('sort_order') + 1 }}">
            <button type="submit" class="btn-primary text-sm px-6 py-2.5 w-full">Add Console</button>
        </form>
    </div>
</div>
@endsection
