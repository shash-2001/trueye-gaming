<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Support\Slots;
use Illuminate\Http\Request;

class AdminSlotController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->query('date', now()->toDateString());
        abort_unless(preg_match('/^\d{4}-\d{2}-\d{2}$/', $date), 422);

        return view('admin.slots', [
            'date' => $date,
            'consoles' => Slots::forDate($date),
            'bookings' => Booking::query()->whereDate('date', $date)->get()
                ->keyBy(fn (Booking $b) => $b->console_id.'-'.substr($b->start_time, 0, 5)),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($this->overlaps($data)) {
            return back()->withErrors(['overlap' => 'This slot overlaps an existing booking.'])->withInput();
        }

        Booking::query()->create($data);

        return redirect()->route('admin.slots', ['date' => $data['date']])->with('saved', true);
    }

    public function update(Request $request, Booking $booking)
    {
        $data = $this->validated($request);

        if ($this->overlaps($data, $booking->id)) {
            return back()->withErrors(['overlap' => 'This slot overlaps an existing booking.'])->withInput();
        }

        $booking->update($data);

        return redirect()->route('admin.slots', ['date' => $data['date']])->with('saved', true);
    }

    public function destroy(Booking $booking)
    {
        $date = $booking->date instanceof \DateTimeInterface ? $booking->date->format('Y-m-d') : $booking->date;
        $booking->delete();

        return redirect()->route('admin.slots', ['date' => $date])->with('saved', true);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'console_id' => ['required', 'exists:consoles,id'],
            'date' => ['required', 'date_format:Y-m-d'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'status' => ['required', 'in:booked,available,reserved,maintenance'],
            'note' => ['nullable', 'string', 'max:200'],
            'player_count' => ['nullable', 'integer', 'min:1', 'max:4'],
        ]);
    }

    private function overlaps(array $data, ?int $excludeId = null): bool
    {
        if (in_array($data['status'], ['available', 'maintenance'], true)) {
            return false;
        }

        return Booking::overlapExists(
            (int) $data['console_id'], $data['date'],
            $data['start_time'], $data['end_time'], $excludeId
        );
    }
}
