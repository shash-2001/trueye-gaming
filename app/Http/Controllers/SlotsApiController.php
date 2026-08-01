<?php

namespace App\Http\Controllers;

use App\Support\Slots;
use Illuminate\Http\Request;

class SlotsApiController extends Controller
{
    public function __invoke(Request $request)
    {
        $date = $request->query('date', now()->toDateString());
        abort_unless(preg_match('/^\d{4}-\d{2}-\d{2}$/', $date), 422);

        return response()->json([
            'date' => $date,
            'consoles' => Slots::forDate($date),
            'is_open' => Slots::isOpenNow(),
            'next_open_label' => Slots::nextOpenLabel(),
        ]);
    }
}
