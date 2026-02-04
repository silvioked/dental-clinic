<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $upcoming = $user->appointments()
            ->with(['dentist', 'service'])
            ->where('appointment_date', '>=', now()->toDateString())
            ->whereNotIn('status', ['cancelled'])
            ->orderBy('appointment_date')
            ->orderBy('start_time')
            ->limit(5)
            ->get();

        return view('user.dashboard', compact('upcoming'));
    }
}
