@extends('layouts.app')

@section('content')
<div class="container page-container">
    <h1>Book an appointment</h1>
    @if(session('error'))<p class="message error">{{ session('error') }}</p>@endif
    @if(session('success'))<p class="message success">{{ session('success') }}</p>@endif

    <form method="POST" action="{{ route('user.book.step1') }}" class="card">
        @csrf
        <label>Service
            <select name="service_id" required>
                <option value="">Select service</option>
                @foreach($services as $s)
                    <option value="{{ $s->id }}">{{ $s->name }} — ${{ number_format($s->price, 2) }} ({{ $s->duration_minutes }} min)</option>
                @endforeach
            </select>
        </label>
        <label>Dentist
            <select name="dentist_id" required>
                <option value="">Select dentist</option>
                @foreach($dentists as $d)
                    <option value="{{ $d->id }}">{{ $d->name }}{{ $d->specialization ? ' — ' . $d->specialization : '' }}</option>
                @endforeach
            </select>
        </label>
        <label>Preferred date <input type="date" name="date" required min="{{ date('Y-m-d') }}"></label>
        <button type="submit" class="btn btn-primary">Show available times</button>
    </form>
</div>
@endsection
