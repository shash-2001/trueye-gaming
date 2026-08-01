<?php

namespace App\Support;

use App\Models\GameConsole;
use App\Models\Setting;

class Slots
{
    /** Hourly slot windows between business open and close, e.g. [['start' => '10:00', 'end' => '11:00'], …] */
    public static function windows(): array
    {
        $hours = self::businessHours();
        $open = (int) explode(':', $hours['open'])[0];
        $close = (int) explode(':', $hours['close'])[0];

        $windows = [];
        for ($h = $open; $h < $close; $h++) {
            $windows[] = [
                'start' => sprintf('%02d:00', $h),
                'end' => sprintf('%02d:00', $h + 1),
            ];
        }

        return $windows;
    }

    /** Active consoles with per-window status for the given date. */
    public static function forDate(string $date): array
    {
        $isToday = $date === now()->toDateString();
        $nowTime = now()->format('H:i');

        $consoles = GameConsole::query()
            ->where('status', 'active')
            ->orderBy('sort_order')
            ->with(['bookings' => fn ($q) => $q->whereDate('date', $date)])
            ->get();

        return $consoles->map(function (GameConsole $console) use ($isToday, $nowTime) {
            $slots = collect(self::windows())->map(function ($w) use ($console, $isToday, $nowTime) {
                $booking = $console->bookings->first(
                    fn ($b) => substr($b->start_time, 0, 5) <= $w['start'] && substr($b->end_time, 0, 5) >= $w['end']
                );
                $status = $booking->status ?? 'available';

                // A slot that's already elapsed today can't be booked anymore —
                // show it as closed rather than misleadingly "available".
                if ($isToday && $status === 'available' && $w['end'] <= $nowTime) {
                    $status = 'past';
                }

                return [
                    'start' => $w['start'],
                    'end' => $w['end'],
                    'status' => $status,
                    'label' => $status === 'past' ? 'Closed' : ucfirst($status),
                ];
            })->all();

            return [
                'id' => $console->id,
                'name' => $console->name,
                'type' => $console->typeLabel(),
                'status' => $console->status,
                'slots' => $slots,
            ];
        })->all();
    }

    public static function formatTime(string $time): string
    {
        [$h, $m] = array_map('intval', explode(':', $time));
        $period = $h >= 12 ? 'PM' : 'AM';
        $display = $h % 12 ?: 12;

        return sprintf('%d:%02d %s', $display, $m, $period);
    }

    public static function businessHours(): array
    {
        return Setting::allAsArray()['business_hours']
            ?? ['open' => '10:00', 'close' => '22:00', 'days' => 'Monday - Sunday'];
    }

    /** Is the lounge open for walk-ins/bookings right now? */
    public static function isOpenNow(): bool
    {
        $hours = self::businessHours();
        $now = now()->format('H:i');

        return $now >= $hours['open'] && $now < $hours['close'];
    }

    /** Human label for when the lounge next opens, e.g. "Opens today at 10:00 AM". */
    public static function nextOpenLabel(): string
    {
        $hours = self::businessHours();
        $isBeforeOpening = now()->format('H:i') < $hours['open'];

        return ($isBeforeOpening ? 'Opens today at ' : 'Opens tomorrow at ').self::formatTime($hours['open']);
    }
}
