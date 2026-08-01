<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Enquiry;
use App\Models\Game;
use App\Models\GameConsole;
use App\Models\Setting;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $today = now()->toDateString();

        return view('admin.dashboard', [
            'consoleCount' => GameConsole::query()->where('status', 'active')->count(),
            'gameCount' => Game::query()->count(),
            'todayBookings' => Booking::query()->whereDate('date', $today)->whereNotIn('status', ['available'])->count(),
            'newEnquiries' => Enquiry::query()->where('status', 'new')->count(),
            'recentEnquiries' => Enquiry::query()->latest()->limit(5)->get(),
            'todaySchedule' => Booking::query()->with('console')->whereDate('date', $today)
                ->whereNotIn('status', ['available'])->orderBy('start_time')->limit(8)->get(),
        ]);
    }

    public function enquiries(Request $request)
    {
        $filter = $request->query('status', 'all');

        return view('admin.enquiries', [
            'filter' => $filter,
            'enquiries' => Enquiry::query()
                ->when($filter !== 'all', fn ($q) => $q->where('status', $filter))
                ->latest()
                ->paginate(20)
                ->withQueryString(),
        ]);
    }

    public function updateEnquiry(Request $request, Enquiry $enquiry)
    {
        $data = $request->validate([
            'status' => ['required', 'in:new,read,replied,rejected'],
        ]);
        $enquiry->update($data);

        return back()->with('saved', true);
    }

    public function settings()
    {
        return view('admin.settings', ['values' => Setting::allAsArray()]);
    }

    public function updateSettings(Request $request)
    {
        $data = $request->validate([
            'business_name' => ['required', 'string', 'max:120'],
            'business_tagline' => ['nullable', 'string', 'max:200'],
            'business_phone' => ['required', 'string', 'max:30'],
            'business_whatsapp' => ['required', 'string', 'max:30'],
            'business_email' => ['required', 'email', 'max:120'],
            'business_address' => ['required', 'string', 'max:300'],
            'google_maps_url' => ['nullable', 'url', 'max:500'],
            'instagram_url' => ['nullable', 'url', 'max:500'],
            'facebook_url' => ['nullable', 'url', 'max:500'],
            'hours_open' => ['required', 'date_format:H:i'],
            'hours_close' => ['required', 'date_format:H:i', 'after:hours_open'],
            'hours_days' => ['required', 'string', 'max:60'],
            'hero_title' => ['required', 'string', 'max:120'],
            'hero_subtitle' => ['required', 'string', 'max:300'],
            'hero_cta_text' => ['required', 'string', 'max:60'],
        ]);

        Setting::set('business_hours', [
            'open' => $data['hours_open'],
            'close' => $data['hours_close'],
            'days' => $data['hours_days'],
        ]);
        unset($data['hours_open'], $data['hours_close'], $data['hours_days']);

        foreach ($data as $key => $value) {
            Setting::set($key, $value);
        }

        return back()->with('saved', true);
    }
}
