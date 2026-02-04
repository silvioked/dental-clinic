<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Appointment::whereDate('appointment_date', today())
            ->whereNotIn('status', ['cancelled'])
            ->count();
        $week = Appointment::whereBetween('appointment_date', [today(), today()->addDays(7)])
            ->whereNotIn('status', ['cancelled'])
            ->count();
        $month = Appointment::whereMonth('appointment_date', now()->month)
            ->whereYear('appointment_date', now()->year)
            ->whereNotIn('status', ['cancelled'])
            ->count();
        $pending = Appointment::where('status', 'pending')->count();

        $upcoming = Appointment::with(['user', 'dentist', 'service'])
            ->where('appointment_date', '>=', today())
            ->whereNotIn('status', ['cancelled'])
            ->orderBy('appointment_date')
            ->orderBy('start_time')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('today', 'week', 'month', 'pending', 'upcoming'));
    }
}
