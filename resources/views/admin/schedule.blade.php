@extends('layouts.app')

@section('content')
<div class="container page-container">
    <h1>Clinic working hours</h1>
    @if(session('success'))<p class="message success">{{ session('success') }}</p>@endif

    <div class="card">
        <p>Set open and close times for each day. Leave empty to close.</p>
        <form method="POST" action="{{ route('admin.schedule.store') }}">
            @csrf
            <table class="data-table">
                <thead>
                    <tr><th>Day</th><th>Open</th><th>Close</th></tr>
                </thead>
                <tbody>
                    @for($d = 0; $d <= 6; $d++)
                        <tr>
                            <td>{{ $days[$d] }}</td>
                            <td><input type="time" name="open_{{ $d }}" value="{{ $byDay[$d]['open'] ?? '' }}"></td>
                            <td><input type="time" name="close_{{ $d }}" value="{{ $byDay[$d]['close'] ?? '' }}"></td>
                        </tr>
                    @endfor
                </tbody>
            </table>
            <button type="submit" class="btn btn-primary">Save hours</button>
        </form>
    </div>
</div>
@endsection
