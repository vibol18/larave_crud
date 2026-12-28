@extends('layouts.app')

@section('title', $teacher->name)

@section('content')
    <p><a href="{{ route('teachers.index') }}">&larr; Back to teachers</a></p>
    <h1 class="h3 mb-4">{{ $teacher->name }}</h1>

    <table class="table table-bordered table-striped bg-white">
        <thead class="table-light">
            <tr>
                <th>Field</th>
                <th>Value</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>ID</strong></td>
                <td>{{ $teacher->id }}</td>
            </tr>
            <tr>
                <td><strong>Name</strong></td>
                <td>{{ $teacher->name }}</td>
            </tr>
            <tr>
                <td><strong>Age</strong></td>
                <td>{{ $teacher->age }}</td>
            </tr>
            <tr>
                <td><strong>Salary</strong></td>
                <td>${{ number_format($teacher->salary, 2) }}</td>
            </tr>
            <tr>
                <td><strong>Experience</strong></td>
                <td>{{ $teacher->experience }} yrs</td>
            </tr>
            <tr>
                <td><strong>Photo</strong></td>
                <td>
                    @if ($teacher->imageUrl)
                        <img src="{{ $teacher->imageUrl }}" alt="{{ $teacher->name }}" class="img-thumbnail" style="width: 160px; height: 160px; object-fit: cover;">
                    @else
                        <span class="text-muted">No photo</span>
                    @endif
                </td>
            </tr>
        </tbody>
    </table>

    <div class="d-flex gap-2 mt-4">
        <a class="btn btn-primary" href="{{ route('teachers.edit', $teacher) }}">Edit</a>
        <form method="POST" action="{{ route('teachers.destroy', $teacher) }}" onsubmit="return confirm('Delete this teacher?');">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger" type="submit">Delete</button>
        </form>
    </div>
@endsection
