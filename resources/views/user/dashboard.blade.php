@extends('layouts.app')

@section('content')
<div class="container page-container">
    <h1>Welcome, {{ auth()->user()->full_name }}</h1>
    <p>Book an appointment or manage your existing ones.</p>

    <section class="card">
        <h2>Quick actions</h2>
        <ul class="action-list">
            <li><a href="{{ route('user.book') }}" class="btn btn-primary">Book an appointment</a></li>
            <li><a href="{{ route('user.appointments') }}" class="btn btn-secondary">View all my appointments</a></li>
        </ul>
    </section>

    <section class="card">
        <h2>Upcoming appointments</h2>
        @if($upcoming->isEmpty())
            <p>You have no upcoming appointments. <a href="{{ route('user.book') }}">Book one now</a>.</p>
        @else
            <ul class="appointment-list">
                @foreach($upcoming as $a)
                    <li>
                        <strong>{{ $a->service->name }}</strong> —
                        {{ $a->appointment_date->format('M j, Y') }} at {{ date('g:i A', strtotime($a->start_time)) }}
                        with {{ $a->dentist->name }}
                        <span class="status status-{{ $a->status }}">{{ ucfirst($a->status) }}</span>
                        <a href="{{ route('user.appointments', ['reschedule' => $a->id]) }}">Reschedule</a>
                        <form method="POST" action="{{ route('user.appointments.cancel', $a) }}" style="display:inline" onsubmit="return confirm('Cancel this appointment?');">
                            @csrf
                            <button type="submit" class="link-danger" style="background:none;border:none;cursor:pointer;padding:0;font:inherit;color:var(--error)">Cancel</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</div>
@endsection
