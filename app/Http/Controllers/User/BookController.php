<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Dentist;
use App\Models\Service;
use App\Services\AvailabilityService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookController extends Controller
{
    public function __construct(
        private AvailabilityService $availability
    ) {}

    public function index(Request $request): View|RedirectResponse
    {
        $services = Service::where('is_active', true)->orderBy('name')->get();
        $dentists = Dentist::where('is_active', true)->orderBy('name')->get();

        return view('user.book', [
            'step' => 1,
            'services' => $services,
            'dentists' => $dentists,
        ]);
    }

    public function step1(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'dentist_id' => ['required', 'exists:dentists,id'],
            'date' => ['required', 'date', 'after_or_equal:today'],
        ], [
            'service_id.required' => 'Please select a service.',
            'dentist_id.required' => 'Please select a dentist.',
            'date.required' => 'Please select a date.',
        ]);

        session(['book' => $validated]);
        return redirect()->route('user.book.step2');
    }

    public function step2(Request $request): View|RedirectResponse
    {
        $book = session('book');
        if (!$book) {
            return redirect()->route('user.book')->with('error', 'Session expired. Please start over.');
        }

        $service = Service::findOrFail($book['service_id']);
        $dentist = Dentist::findOrFail($book['dentist_id']);
        $slots = $this->availability->getAvailableSlots(
            $book['date'],
            (int) $book['dentist_id'],
            (int) $service->duration_minutes
        );

        return view('user.book-step2', [
            'book' => $book,
            'service' => $service,
            'dentist' => $dentist,
            'slots' => $slots,
        ]);
    }

    public function confirm(Request $request): RedirectResponse
    {
        $book = session('book');
        if (!$book) {
            return redirect()->route('user.book')->with('error', 'Invalid session. Please start over.');
        }

        $validated = $request->validate([
            'slot_start' => ['required', 'string'],
        ], [
            'slot_start.required' => 'Please select a time slot.',
        ]);

        $service = Service::findOrFail($book['service_id']);
        $duration = (int) $service->duration_minutes;
        $start = $validated['slot_start'];
        $end = date('H:i:s', strtotime($start.' +'.$duration.' minutes'));

        $appointment = auth()->user()->appointments()->create([
            'dentist_id' => $book['dentist_id'],
            'service_id' => $book['service_id'],
            'appointment_date' => $book['date'],
            'start_time' => strlen($start) === 5 ? $start.':00' : $start,
            'end_time' => strlen($end) === 5 ? $end : $end,
            'status' => 'pending',
        ]);

        session()->forget('book');
        $dentist = Dentist::find($book['dentist_id']);

        return redirect()->route('user.book')->with('success',
            'Appointment booked. '.$service->name.' on '.$appointment->appointment_date->format('M j, Y').' at '.
            date('g:i A', strtotime($start)).' with '.$dentist->name.'.'
        );
    }
}
