<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->get('filter', 'all');
        $period = $request->get('period', 'upcoming');
        $editId = (int) $request->get('edit', 0);

        $query = Appointment::with(['user', 'dentist', 'service']);

        if ($period === 'past') {
            $query->where(function ($q) {
                $q->where('appointment_date', '<', today())
                    ->orWhereIn('status', ['cancelled', 'completed']);
            });
            $query->orderByDesc('appointment_date')->orderByDesc('start_time');
        } else {
            $query->where('appointment_date', '>=', today())
                ->whereNotIn('status', ['cancelled']);
            $query->orderBy('appointment_date')->orderBy('start_time');
        }

        if ($filter === 'pending') {
            $query->where('status', 'pending');
        }

        $appointments = $query->get();
        $editApp = $editId ? $appointments->firstWhere('id', $editId) ?? Appointment::with(['user', 'dentist', 'service'])->find($editId) : null;

        return view('admin.appointments', [
            'appointments' => $appointments,
            'editApp' => $editApp,
            'filter' => $filter,
            'period' => $period,
        ]);
    }

    public function action(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'exists:appointments,id'],
            'action' => ['required', 'in:approve,cancel,reschedule'],
        ]);

        $appointment = Appointment::findOrFail($validated['id']);

        if ($validated['action'] === 'approve') {
            $appointment->update(['status' => 'approved']);
            $message = 'Appointment approved.';
        } elseif ($validated['action'] === 'cancel') {
            $appointment->update(['status' => 'cancelled']);
            $message = 'Appointment cancelled.';
        } else {
            $request->validate([
                'date' => ['required', 'date'],
                'time' => ['required', 'string'],
            ]);
            $service = Service::find($appointment->service_id);
            $duration = $service ? (int) $service->duration_minutes : 30;
            $end = date('H:i:s', strtotime($request->time.' +'.$duration.' minutes'));
            $appointment->update([
                'appointment_date' => $request->date,
                'start_time' => strlen($request->time) === 5 ? $request->time.':00' : $request->time,
                'end_time' => $end,
            ]);
            $message = 'Appointment rescheduled.';
        }

        return redirect()->route('admin.appointments', [
            'period' => $request->get('period', 'upcoming'),
            'filter' => $request->get('filter', 'all'),
        ])->with('success', $message);
    }
}
