<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function index(): View
    {
        $tab = request('tab', 'upcoming');
        $user = auth()->user();

        if ($tab === 'past') {
            $appointments = $user->appointments()
                ->with(['dentist', 'service'])
                ->where(function ($q) {
                    $q->where('appointment_date', '<', now()->toDateString())
                        ->orWhereIn('status', ['cancelled', 'completed']);
                })
                ->orderByDesc('appointment_date')
                ->orderByDesc('start_time')
                ->get();
        } else {
            $appointments = $user->appointments()
                ->with(['dentist', 'service'])
                ->where('appointment_date', '>=', now()->toDateString())
                ->whereNotIn('status', ['cancelled'])
                ->orderBy('appointment_date')
                ->orderBy('start_time')
                ->get();
        }

        return view('user.appointments', [
            'appointments' => $appointments,
            'tab' => $tab,
        ]);
    }
}
