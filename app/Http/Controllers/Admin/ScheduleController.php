<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClinicHour;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(): View
    {
        $hours = ClinicHour::orderBy('day_of_week')->get();
        $byDay = [];
        for ($d = 0; $d <= 6; $d++) {
            $h = $hours->firstWhere('day_of_week', $d);
            $byDay[$d] = [
                'open' => $h ? substr($h->open_time, 0, 5) : '',
                'close' => $h ? substr($h->close_time, 0, 5) : '',
            ];
        }
        $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

        return view('admin.schedule', compact('byDay', 'days'));
    }

    public function store(Request $request): RedirectResponse
    {
        for ($d = 0; $d <= 6; $d++) {
            $open = trim($request->input("open_{$d}", ''));
            $close = trim($request->input("close_{$d}", ''));
            if ($open !== '' && $close !== '') {
                $openTime = strlen($open) === 5 ? $open.':00' : $open;
                $closeTime = strlen($close) === 5 ? $close.':00' : $close;
                ClinicHour::updateOrCreate(
                    ['day_of_week' => $d],
                    ['open_time' => $openTime, 'close_time' => $closeTime]
                );
            }
        }

        return redirect()->route('admin.schedule')->with('success', 'Hours saved.');
    }
}
