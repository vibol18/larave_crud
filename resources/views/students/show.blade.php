@extends('layouts.app')

@section('title', $student->name)

@section('content')
    <p><a href="{{ route('students.index') }}">&larr; Back to students</a></p>
    <h1 class="h3 mb-4">{{ $student->name }}</h1>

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
                <td>{{ $student->id }}</td>
            </tr>
            <tr>
                <td><strong>Name</strong></td>
                <td>{{ $student->name }}</td>
            </tr>
            <tr>
                <td><strong>Photo</strong></td>
                <td>
                    @if ($student->imageUrl)
                        <img src="{{ $student->imageUrl }}" alt="{{ $student->name }}" class="img-thumbnail" style="width: 160px; height: 160px; object-fit: cover;">
                    @else
                        <span class="text-muted">No photo</span>
                    @endif
                </td>
            </tr>
        </tbody>
    </table>

    <div class="d-flex gap-2 mt-4">
        <a class="btn btn-primary" href="{{ route('students.edit', $student) }}">Edit</a>
        <form method="POST" action="{{ route('students.destroy', $student) }}" onsubmit="return confirm('Delete this student?');">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger" type="submit">Delete</button>
        </form>
    </div>
@endsection
