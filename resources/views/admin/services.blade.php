@extends('layouts.app')

@section('content')
<div class="container page-container">
    <h1>Manage services</h1>
    @if(session('success'))<p class="message success">{{ session('success') }}</p>@endif

    <div class="card">
        <h2>Add service</h2>
        <form method="POST" action="{{ route('admin.services.store') }}" class="form-inline">
            @csrf
            <input type="hidden" name="action" value="add">
            <label>Name <input type="text" name="name" required></label>
            <label>Description <input type="text" name="description"></label>
            <label>Price $ <input type="number" name="price" step="0.01" min="0" required></label>
            <label>Duration (min) <input type="number" name="duration_minutes" value="30" min="15" step="15"></label>
            <button type="submit" class="btn btn-primary">Add</button>
        </form>
    </div>

    <table class="data-table card">
        <thead>
            <tr><th>Name</th><th>Description</th><th>Price</th><th>Duration</th><th>Active</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @foreach($services as $s)
                <tr>
                    <td>{{ $s->name }}</td>
                    <td>{{ Str::limit($s->description ?? '', 40) }}</td>
                    <td>${{ number_format($s->price, 2) }}</td>
                    <td>{{ $s->duration_minutes }} min</td>
                    <td>{{ $s->is_active ? 'Yes' : 'No' }}</td>
                    <td><a href="#" onclick="document.getElementById('edit-s-{{ $s->id }}').style.display='block';return false">Edit</a></td>
                </tr>
                <tr id="edit-s-{{ $s->id }}" style="display:none">
                    <td colspan="6">
                        <form method="POST" action="{{ route('admin.services.store') }}" class="edit-form-inline">
                            @csrf
                            <input type="hidden" name="action" value="edit">
                            <input type="hidden" name="id" value="{{ $s->id }}">
                            <label>Name <input type="text" name="name" value="{{ old('name', $s->name) }}" required></label>
                            <label>Description <input type="text" name="description" value="{{ old('description', $s->description) }}"></label>
                            <label>Price $ <input type="number" name="price" step="0.01" min="0" value="{{ $s->price }}" required></label>
                            <label>Duration <input type="number" name="duration_minutes" value="{{ $s->duration_minutes }}" min="15" step="15"></label>
                            <label><input type="checkbox" name="is_active" value="1" {{ $s->is_active ? 'checked' : '' }}> Active</label>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
