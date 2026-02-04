@extends('layouts.app')

@section('content')
<div class="container page-container">
    <h1>Manage users</h1>

    <table class="data-table card">
        <thead>
            <tr><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Joined</th></tr>
        </thead>
        <tbody>
            @foreach($users as $u)
                <tr>
                    <td>{{ $u->full_name }}</td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->phone ?? '' }}</td>
                    <td><span class="role role-{{ $u->role }}">{{ $u->role === 'admin' ? 'Admin' : 'Patient' }}</span></td>
                    <td>{{ $u->created_at?->format('M j, Y') ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
