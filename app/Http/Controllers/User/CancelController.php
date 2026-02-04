<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CancelController extends Controller
{
    public function cancel(Request $request, Appointment $appointment): RedirectResponse
    {
        if ($appointment->user_id !== auth()->id()) {
            abort(403);
        }
        if (in_array($appointment->status, ['cancelled'], true)) {
            return redirect()->route('user.appointments')->with('error', 'Appointment not found or already cancelled.');
        }

        $appointment->update(['status' => 'cancelled']);
        return redirect()->route('user.appointments')->with('success', 'Appointment cancelled.');
    }
}
