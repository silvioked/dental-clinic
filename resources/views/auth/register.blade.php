@extends('layouts.app')

@section('content')
<div class="main-content auth-content">
    <div class="auth-box">
        <h1>Create account</h1>
        @if($errors->any())
            <p class="message error">{{ $errors->first() }}</p>
        @endif
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <label>Full name <input type="text" name="full_name" required value="{{ old('full_name') }}"></label>
            <label>Email <input type="email" name="email" required value="{{ old('email') }}"></label>
            <label>Password <input type="password" name="password" required minlength="6"></label>
            <label>Confirm password <input type="password" name="password_confirmation" required minlength="6"></label>
            <label>Phone (optional) <input type="tel" name="phone" value="{{ old('phone') }}"></label>
            <button type="submit">Register</button>
        </form>
        <p class="auth-switch">Already have an account? <a href="{{ route('login') }}">Log in</a></p>
    </div>
</div>
@endsection
