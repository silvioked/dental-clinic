@extends('layouts.app')

@section('content')
<div class="container page-container">
    <h1>Manage dentists</h1>
    @if(session('success'))<p class="message success">{{ session('success') }}</p>@endif

    <div class="card">
        <h2>Add dentist</h2>
        <form method="POST" action="{{ route('admin.dentists.store') }}" class="form-inline">
            @csrf
            <input type="hidden" name="action" value="add">
            <label>Name <input type="text" name="name" required></label>
            <label>Specialization <input type="text" name="specialization"></label>
            <label>Bio <textarea name="bio" rows="2"></textarea></label>
            <button type="submit" class="btn btn-primary">Add</button>
        </form>
    </div>

    <table class="data-table card">
        <thead>
            <tr><th>Name</th><th>Specialization</th><th>Bio</th><th>Active</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @foreach($dentists as $d)
                <tr>
                    <td>{{ $d->name }}</td>
                    <td>{{ $d->specialization ?? '' }}</td>
                    <td>{{ Str::limit($d->bio ?? '', 50) }}</td>
                    <td>{{ $d->is_active ? 'Yes' : 'No' }}</td>
                    <td><a href="#" onclick="document.getElementById('edit-{{ $d->id }}').style.display='block';return false">Edit</a></td>
                </tr>
                <tr id="edit-{{ $d->id }}" style="display:none">
                    <td colspan="5">
                        <form method="POST" action="{{ route('admin.dentists.store') }}" class="edit-form-inline">
                            @csrf
                            <input type="hidden" name="action" value="edit">
                            <input type="hidden" name="id" value="{{ $d->id }}">
                            <label>Name <input type="text" name="name" value="{{ old('name', $d->name) }}" required></label>
                            <label>Specialization <input type="text" name="specialization" value="{{ old('specialization', $d->specialization) }}"></label>
                            <label>Bio <textarea name="bio" rows="2">{{ old('bio', $d->bio) }}</textarea></label>
                            <label><input type="checkbox" name="is_active" value="1" {{ $d->is_active ? 'checked' : '' }}> Active</label>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
