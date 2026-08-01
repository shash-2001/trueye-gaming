<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Game;
use App\Models\GameConsole;
use App\Models\Pricing;
use App\Models\Review;
use App\Support\Slots;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'consoles' => GameConsole::query()->where('status', 'active')->orderBy('sort_order')->get(),
            'pricing' => Pricing::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'reviews' => Review::query()->where('is_active', true)->orderBy('sort_order')->limit(3)->get(),
            'gameTitles' => Game::query()->orderBy('sort_order')->pluck('title'),
        ]);
    }

    public function games()
    {
        return view('pages.games', [
            'games' => Game::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function pricing()
    {
        return view('pages.pricing', [
            'pricing' => Pricing::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'faqs' => Faq::query()->where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function booking(\Illuminate\Http\Request $request)
    {
        // Bookable window: today through 6 days ahead
        $options = collect(range(0, 6))->map(fn (int $i) => now()->addDays($i)->toDateString());
        $date = $request->query('date', $options->first());
        if (! $options->contains($date)) {
            $date = $options->first();
        }

        return view('pages.booking', [
            'date' => $date,
            'dateOptions' => $options,
            'consoles' => Slots::forDate($date),
        ]);
    }

    public function about()
    {
        return view('pages.about', [
            'consoles' => GameConsole::query()->where('status', 'active')->orderBy('sort_order')->get(),
        ]);
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
