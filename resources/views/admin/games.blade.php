@extends('layouts.admin')

@section('title', 'Games')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="font-display font-bold text-white text-2xl uppercase">Game Library</h1>
    <button type="button" data-modal-open="add-game-modal" class="btn-primary text-sm px-6 py-2.5">+ Add Game</button>
</div>

<div class="grid grid-cols-1 xl:grid-cols-2 gap-5 mb-8">
    @foreach ($games as $game)
        <form method="POST" action="{{ route('admin.games.update', $game) }}" enctype="multipart/form-data" class="gaming-card p-5">
            @csrf
            @method('PUT')
            <div class="flex gap-4">
                <div class="w-20 h-24 rounded-lg overflow-hidden bg-white/5 border border-white/10 shrink-0 flex items-center justify-center">
                    @if ($game->cover_url)
                        <img src="{{ $game->cover_url }}" alt="" class="w-full h-full object-cover">
                    @else
                        <span class="text-[9px] text-white/30 uppercase tracking-wider text-center px-1">No cover</span>
                    @endif
                </div>
                <div class="flex-1 min-w-0 space-y-2.5">
                    <div class="grid grid-cols-2 gap-2.5">
                        <input name="title" value="{{ $game->title }}" class="gaming-input py-1.5 text-sm" required>
                        <input name="genre" value="{{ $game->genre }}" class="gaming-input py-1.5 text-sm" required>
                    </div>
                    <div class="grid grid-cols-[4.5rem_4.5rem_1fr] gap-2.5 items-center">
                        <input name="max_players" type="number" min="1" max="8" value="{{ $game->max_players }}" class="gaming-input py-1.5 text-sm" title="Max players" required>
                        <input name="sort_order" type="number" value="{{ $game->sort_order }}" class="gaming-input py-1.5 text-sm" title="Sort order" required>
                        <label class="flex items-center gap-2 text-xs text-white/60 whitespace-nowrap">
                            <input type="checkbox" name="is_featured" value="1" @checked($game->is_featured) class="accent-[#00AEEF] w-4 h-4"> Featured
                        </label>
                    </div>
                    <div>
                        <label class="text-[10px] text-white/40 uppercase tracking-wider block mb-1">Replace cover image</label>
                        <input type="file" name="cover_file" accept="image/*"
                               class="block w-full text-xs text-white/50 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-[#00AEEF]/15 file:text-[#00AEEF] file:text-xs file:font-semibold hover:file:bg-[#00AEEF]/25 file:cursor-pointer">
                    </div>
                    <input type="hidden" name="cover_url" value="{{ $game->cover_url }}">
                    <input type="hidden" name="description" value="{{ $game->description }}">
                    <div class="flex items-center gap-4 pt-1">
                        <button type="submit" class="text-xs text-[#00AEEF] hover:text-white uppercase tracking-wider font-semibold">Save</button>
                        <button type="submit" form="delete-game-{{ $game->id }}" class="text-xs text-red-400/60 hover:text-red-400 uppercase tracking-wider"
                                onclick="return confirm('Delete {{ $game->title }}?')">Delete</button>
                    </div>
                </div>
            </div>
        </form>
        <form id="delete-game-{{ $game->id }}" method="POST" action="{{ route('admin.games.destroy', $game) }}" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    @endforeach
</div>

<div id="add-game-modal" class="modal-overlay hidden">
    <div class="modal-backdrop" data-modal-close></div>
    <div class="modal-card p-6">
        <div class="flex items-center justify-between mb-5">
            <h2 class="font-display font-semibold text-white text-lg uppercase">Add Game</h2>
            <button type="button" data-modal-close class="p-1 text-white/40 hover:text-white text-lg leading-none">✕</button>
        </div>
        <form method="POST" action="{{ route('admin.games.store') }}" enctype="multipart/form-data" class="space-y-3">
        @csrf
        <div class="grid grid-cols-2 gap-3">
            <input name="title" placeholder="Game title" class="gaming-input py-2" required>
            <input name="genre" placeholder="Genre" class="gaming-input py-2" required>
            <div>
                <label class="text-[10px] text-white/40 uppercase tracking-wider block mb-1">Max players</label>
                <input name="max_players" type="number" min="1" max="8" value="2" class="gaming-input py-2" required>
            </div>
            <div>
                <label class="text-[10px] text-white/40 uppercase tracking-wider block mb-1">Sort order</label>
                <input name="sort_order" type="number" value="{{ $games->max('sort_order') + 1 }}" class="gaming-input py-2" required>
            </div>
        </div>
        <textarea name="description" placeholder="Short description (optional)" rows="2" class="gaming-input py-2 resize-none"></textarea>
        <div>
            <label class="text-[10px] text-white/40 uppercase tracking-wider block mb-1">Cover image (upload)</label>
            <input type="file" name="cover_file" accept="image/*"
                   class="block w-full text-sm text-white/50 file:mr-4 file:py-2.5 file:px-5 file:rounded-xl file:border-0 file:bg-linear-to-r file:from-[#006FCE] file:to-[#00AEEF] file:text-white file:text-sm file:font-semibold file:cursor-pointer hover:file:brightness-110">
            <p class="text-[11px] text-white/30 mt-1.5">JPG, PNG, WEBP or AVIF — up to 4 MB. Or paste a URL below instead.</p>
        </div>
        <input name="cover_url" placeholder="…or cover image URL (optional)" class="gaming-input py-2">
            <label class="flex items-center gap-2 text-sm text-white/60">
                <input type="checkbox" name="is_featured" value="1" class="accent-[#00AEEF] w-4 h-4"> Featured on games page
            </label>
            <button type="submit" class="btn-primary text-sm px-6 py-2.5 w-full">Add Game</button>
        </form>
    </div>
</div>
@endsection
