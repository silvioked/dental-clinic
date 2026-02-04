@extends('layouts.app')

@section('content')
<div class="container page-container">
    <h1>Manage appointments</h1>
    @if(session('success'))<p class="message success">{{ session('success') }}</p>@endif

    <nav class="tabs">
        <a href="{{ route('admin.appointments', ['period' => 'upcoming']) }}" class="{{ $period !== 'past' ? 'active' : '' }}">Upcoming</a>
        <a href="{{ route('admin.appointments', ['period' => 'past']) }}" class="{{ $period === 'past' ? 'active' : '' }}">Past</a>
    </nav>
    <p>
        <a href="{{ route('admin.appointments', ['period' => $period, 'filter' => 'all']) }}" class="btn btn-small {{ $filter === 'all' ? 'active' : '' }}">All</a>
        <a href="{{ route('admin.appointments', ['period' => $period, 'filter' => 'pending']) }}" class="btn btn-small {{ $filter === 'pending' ? 'active' : '' }}">Pending</a>
    </p>

    @if($editApp)
        <div class="card edit-form">
            <h2>Edit appointment #{{ $editApp->id }}</h2>
            <form method="POST" action="{{ route('admin.appointments.action') }}">
                @csrf
                <input type="hidden" name="id" value="{{ $editApp->id }}">
                <input type="hidden" name="period" value="{{ $period }}">
                <input type="hidden" name="filter" value="{{ $filter }}">
                <p>Patient: {{ $editApp->user->full_name }} | Service: {{ $editApp->service->name }} | Dentist: {{ $editApp->dentist->name }}</p>
                <label>Date <input type="date" name="date" value="{{ $editApp->appointment_date->format('Y-m-d') }}" required></label>
                <label>Time <input type="time" name="time" value="{{ substr($editApp->start_time, 0, 5) }}" required></label>
                <button type="submit" name="action" value="reschedule" class="btn btn-primary">Reschedule</button>
                @if($editApp->status === 'pending')
                    <button type="submit" name="action" value="approve" class="btn btn-secondary">Approve</button>
                @endif
                <button type="submit" name="action" value="cancel" class="btn btn-danger" onclick="return confirm('Cancel this appointment?')">Cancel</button>
            </form>
        </div>
    @endif

    @if($appointments->isEmpty())
        <p>No appointments found.</p>
    @else
        <table class="data-table card">
            <thead>
                <tr><th>Date</th><th>Time</th><th>Patient</th><th>Dentist</th><th>Service</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @foreach($appointments as $a)
                    <tr>
                        <td>{{ $a->appointment_date->format('M j, Y') }}</td>
                        <td>{{ date('g:i A', strtotime($a->start_time)) }}</td>
                        <td>{{ $a->user->full_name }}</td>
                        <td>{{ $a->dentist->name }}</td>
                        <td>{{ $a->service->name }}</td>
                        <td><span class="status status-{{ $a->status }}">{{ ucfirst($a->status) }}</span></td>
                        <td><a href="{{ route('admin.appointments', ['period' => $period, 'filter' => $filter, 'edit' => $a->id]) }}">Edit</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
