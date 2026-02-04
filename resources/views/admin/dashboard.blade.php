@extends('layouts.app')

@section('content')
<div class="container page-container">
    <h1>Admin dashboard</h1>

    <section class="stats grid">
        <div class="card stat-card">
            <h3>Today</h3>
            <p class="stat-number">{{ $today }}</p>
            <p>appointments</p>
        </div>
        <div class="card stat-card">
            <h3>This week</h3>
            <p class="stat-number">{{ $week }}</p>
            <p>appointments</p>
        </div>
        <div class="card stat-card">
            <h3>This month</h3>
            <p class="stat-number">{{ $month }}</p>
            <p>appointments</p>
        </div>
        <div class="card stat-card">
            <h3>Pending approval</h3>
            <p class="stat-number">{{ $pending }}</p>
        </div>
    </section>

    <section class="card">
        <h2>Upcoming appointments</h2>
        @if($upcoming->isEmpty())
            <p>No upcoming appointments.</p>
        @else
            <table class="data-table">
                <thead>
                    <tr><th>Date</th><th>Time</th><th>Patient</th><th>Dentist</th><th>Service</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @foreach($upcoming as $a)
                        <tr>
                            <td>{{ $a->appointment_date->format('M j, Y') }}</td>
                            <td>{{ date('g:i A', strtotime($a->start_time)) }}</td>
                            <td>{{ $a->user->full_name }}</td>
                            <td>{{ $a->dentist->name }}</td>
                            <td>{{ $a->service->name }}</td>
                            <td><span class="status status-{{ $a->status }}">{{ ucfirst($a->status) }}</span></td>
                            <td><a href="{{ route('admin.appointments', ['edit' => $a->id]) }}">Edit</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
        <p><a href="{{ route('admin.appointments') }}" class="btn btn-secondary">View all appointments</a></p>
    </section>
</div>
@endsection
