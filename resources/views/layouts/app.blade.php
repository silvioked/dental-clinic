<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle ?? config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<header class="site-header">
    <div class="container">
        <a href="{{ url('/') }}" class="logo">{{ config('app.name') }}</a>
        <nav>
            @auth
                <span class="user-name">{{ auth()->user()->full_name }} ({{ auth()->user()->role === 'admin' ? 'Admin' : 'Patient' }})</span>
                @if(auth()->user()->role === 'user')
                    <a href="{{ route('user.dashboard') }}" class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">Dashboard</a>
                    <a href="{{ route('user.book') }}" class="{{ request()->routeIs('user.book*') ? 'active' : '' }}">Book</a>
                    <a href="{{ route('user.appointments') }}" class="{{ request()->routeIs('user.appointments') ? 'active' : '' }}">My Appointments</a>
                @endif
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
                    <a href="{{ route('admin.appointments') }}" class="{{ request()->routeIs('admin.appointments') ? 'active' : '' }}">Appointments</a>
                    <a href="{{ route('admin.dentists') }}" class="{{ request()->routeIs('admin.dentists') ? 'active' : '' }}">Dentists</a>
                    <a href="{{ route('admin.services') }}" class="{{ request()->routeIs('admin.services') ? 'active' : '' }}">Services</a>
                    <a href="{{ route('admin.schedule') }}" class="{{ request()->routeIs('admin.schedule') ? 'active' : '' }}">Hours</a>
                    <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users') ? 'active' : '' }}">Users</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button type="submit" class="btn btn-small" style="background:transparent;border:none;cursor:pointer;padding:0;color:inherit;font-size:inherit">Logout</button>
                </form>
            @endauth
        </nav>
    </div>
</header>
<main class="main-content">
    @yield('content')
</main>
<footer class="site-footer">
    <div class="container">
        <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
    </div>
</footer>
</body>
</html>
