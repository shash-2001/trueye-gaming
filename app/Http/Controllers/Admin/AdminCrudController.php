<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\GameConsole;
use App\Models\Pricing;
use Illuminate\Http\Request;

class AdminCrudController extends Controller
{
    // ---- Consoles ----

    public function consoles()
    {
        return view('admin.consoles', [
            'consoles' => GameConsole::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function storeConsole(Request $request)
    {
        GameConsole::query()->create($this->consoleData($request));

        return back()->with('saved', true);
    }

    public function updateConsole(Request $request, GameConsole $console)
    {
        $console->update($this->consoleData($request));

        return back()->with('saved', true);
    }

    public function destroyConsole(GameConsole $console)
    {
        $console->delete();

        return back()->with('saved', true);
    }

    private function consoleData(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'type' => ['required', 'in:ps5,pc,vr,xbox,switch'],
            'status' => ['required', 'in:active,maintenance,inactive'],
            'tv_details' => ['nullable', 'string', 'max:120'],
            'controller_count' => ['required', 'integer', 'min:1', 'max:8'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:4096'],
            'games_installed' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['required', 'integer'],
        ]);

        $data['games_installed'] = array_values(array_filter(array_map(
            'trim', explode(',', $data['games_installed'] ?? '')
        )));

        // An uploaded cover image wins over any pasted URL
        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('consoles', 'public');
            $data['image_url'] = '/storage/'.$path;
        }
        unset($data['image_file']);

        return $data;
    }

    // ---- Games ----

    public function games()
    {
        return view('admin.games', [
            'games' => Game::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function storeGame(Request $request)
    {
        Game::query()->create($this->gameData($request));

        return back()->with('saved', true);
    }

    public function updateGame(Request $request, Game $game)
    {
        $game->update($this->gameData($request));

        return back()->with('saved', true);
    }

    public function destroyGame(Game $game)
    {
        $game->delete();

        return back()->with('saved', true);
    }

    private function gameData(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'genre' => ['required', 'string', 'max:60'],
            'max_players' => ['required', 'integer', 'min:1', 'max:8'],
            'description' => ['nullable', 'string', 'max:500'],
            'cover_url' => ['nullable', 'string', 'max:500'],
            'cover_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:4096'],
            'is_featured' => ['nullable'],
            'sort_order' => ['required', 'integer'],
        ]);
        $data['is_featured'] = $request->boolean('is_featured');

        // An uploaded cover image wins over any pasted URL
        if ($request->hasFile('cover_file')) {
            $path = $request->file('cover_file')->store('covers', 'public');
            $data['cover_url'] = '/storage/'.$path;
        }
        unset($data['cover_file']);

        return $data;
    }

    // ---- Pricing ----

    public function pricing()
    {
        return view('admin.pricing', [
            'plans' => Pricing::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function updatePricing(Request $request, Pricing $plan)
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:60'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:300'],
            'badge' => ['nullable', 'string', 'max:40'],
            'highlight' => ['nullable'],
            'is_active' => ['nullable'],
        ]);
        $data['highlight'] = $request->boolean('highlight');
        $data['is_active'] = $request->boolean('is_active');

        $plan->update($data);

        return back()->with('saved', true);
    }
}
