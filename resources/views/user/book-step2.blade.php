@extends('layouts.app')

@section('content')
<div class="container page-container">
    <h1>Book an appointment</h1>
    <div class="card">
        <p><strong>Service:</strong> {{ $service->name }} | <strong>Dentist:</strong> {{ $dentist->name }} | <strong>Date:</strong> {{ \Carbon\Carbon::parse($book['date'])->format('l, M j') }}</p>
        @if(empty($slots))
            <p class="message error">No available slots for this date. <a href="{{ route('user.book') }}">Choose another date</a>.</p>
        @else
            <form method="POST" action="{{ route('user.book.confirm') }}">
                @csrf
                <p>Available times:</p>
                <ul class="slot-list">
                    @foreach($slots as $slot)
                        <li><label><input type="radio" name="slot_start" value="{{ $slot['start'] }}" required> {{ date('g:i A', strtotime($slot['start'])) }}</label></li>
                    @endforeach
                </ul>
                <button type="submit" class="btn btn-primary">Confirm booking</button>
                <a href="{{ route('user.book') }}" class="btn btn-secondary">Change date/service</a>
            </form>
        @endif
    </div>
</div>
@endsection
