@extends('layouts.app')

@section('content')
<div class="main-content auth-content">
    <div class="auth-box">
        <h1>Log in</h1>
        @if($errors->any())
            <p class="message error">{{ $errors->first() }}</p>
        @endif
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label>Email <input type="email" name="email" required value="{{ old('email') }}" autofocus></label>
            <label>Password <input type="password" name="password" required></label>
            <button type="submit">Log in</button>
        </form>
        <p class="auth-switch">Don't have an account? <a href="{{ route('register') }}">Register</a></p>
    </div>
</div>
@endsection
