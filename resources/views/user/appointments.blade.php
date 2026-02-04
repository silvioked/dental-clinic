@extends('layouts.app')

@section('content')
<div class="container page-container">
    <h1>My appointments</h1>
    @if(session('success'))<p class="message success">{{ session('success') }}</p>@endif
    @if(session('error'))<p class="message error">{{ session('error') }}</p>@endif
    <nav class="tabs">
        <a href="{{ route('user.appointments', ['tab' => 'upcoming']) }}" class="{{ $tab !== 'past' ? 'active' : '' }}">Upcoming</a>
        <a href="{{ route('user.appointments', ['tab' => 'past']) }}" class="{{ $tab === 'past' ? 'active' : '' }}">Past</a>
    </nav>

    @if(request('reschedule'))
        <p class="message info">To reschedule, <a href="{{ route('user.book') }}">book a new appointment</a> for your preferred time, then cancel the old one below.</p>
    @endif

    @if($appointments->isEmpty())
        <p>{{ $tab === 'past' ? 'No past appointments.' : 'No upcoming appointments. ' }}@if($tab !== 'past')<a href="{{ route('user.book') }}">Book one</a>.@endif</p>
    @else
        <ul class="appointment-list card-list">
            @foreach($appointments as $a)
                <li class="card">
                    <strong>{{ $a->service->name }}</strong><br>
                    {{ $a->appointment_date->format('l, M j, Y') }} · {{ date('g:i A', strtotime($a->start_time)) }}–{{ date('g:i A', strtotime($a->end_time)) }}<br>
                    Dentist: {{ $a->dentist->name }} · ${{ number_format($a->service->price, 2) }}<br>
                    <span class="status status-{{ $a->status }}">{{ ucfirst($a->status) }}</span>
                    @if($tab !== 'past' && !in_array($a->status, ['cancelled', 'completed']))
                        <div class="actions">
                            <a href="{{ route('user.book') }}">Reschedule</a>
                            <form method="POST" action="{{ route('user.appointments.cancel', $a) }}" style="display:inline" onsubmit="return confirm('Cancel this appointment?');">
                                @csrf
                                <button type="submit" class="link-danger" style="background:none;border:none;cursor:pointer;padding:0;font:inherit;color:var(--error)">Cancel</button>
                            </form>
                        </div>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection
